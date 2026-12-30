import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';
import 'parent_sheets.dart';

class ParentHomeScreen extends StatelessWidget {
  final AppState state;
  final VoidCallback onOpenResults;
  final ValueChanged<TutorModel> onOpenTutor;
  final VoidCallback onOpenPost;
  final Widget bottomNav;

  const ParentHomeScreen({
    super.key,
    required this.state,
    required this.onOpenResults,
    required this.onOpenTutor,
    required this.onOpenPost,
    required this.bottomNav,
  });

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.parent);
    final topTutors = state.tutors.take(2).toList();
    final cats = state.categories;

    return HeroSheetScaffold(
      bottomNavigationBar: bottomNav,
      heroContent: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              LocPillButton(
                label: '📍 ${state.location} ▾',
                onTap: () => showLocationPickerSheet(context, state),
              ),
              PopupMenuButton<UserRole>(
                onSelected: state.setRole,
                child: const LocPillButton(
                  label: 'Role: Parent ▾',
                ),
                itemBuilder: (_) => const [
                  PopupMenuItem(
                    value: UserRole.parent,
                    child: Text('Parent / Student'),
                  ),
                  PopupMenuItem(value: UserRole.tutor, child: Text('Tutor')),
                ],
              ),
            ],
          ),
          const SizedBox(height: 12),
          Text(
            'Find your tutor',
            style: AppTheme.headingStyle(fontSize: 20),
          ),
          const SizedBox(height: 3),
          Text(
            state.isSignedIn
                ? 'Welcome back, ${state.userName}'
                : 'Browsing as guest — sign in happens when you book',
            style: const TextStyle(fontSize: 12.5, color: AppColors.mutedLight),
          ),
        ],
      ),
      sheetChildren: [
        TextField(
          decoration: InputDecoration(
            hintText: 'Subject, skill or exam — “Maths”, “Guitar”, “NEET”…',
            prefixIcon: const Icon(Icons.search, color: AppColors.muted),
            contentPadding: const EdgeInsets.symmetric(
              horizontal: 18,
              vertical: 13,
            ),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(999),
              borderSide: const BorderSide(color: AppColors.line),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(999),
              borderSide: const BorderSide(color: AppColors.line),
            ),
          ),
          textInputAction: TextInputAction.search,
          onSubmitted: (value) {
            state.setSearchQuery(value);
            onOpenResults();
          },
        ),
        const SizedBox(height: 14),
        SizedBox(
          height: 82,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            itemCount: cats.length,
            separatorBuilder: (_, _) => const SizedBox(width: 10),
            itemBuilder: (_, i) {
              final cat = cats[i];
              final selected = state.selectedCategory == cat.name;
              return GestureDetector(
                onTap: () {
                  state.setSelectedCategory(cat.name);
                  onOpenResults();
                },
                child: SizedBox(
                  width: 72,
                  child: Column(
                    children: [
                      Container(
                        width: 56,
                        height: 56,
                        decoration: BoxDecoration(
                          color: selected ? accent.primary : AppColors.card,
                          borderRadius: BorderRadius.circular(20),
                          boxShadow: [
                            BoxShadow(
                              color: const Color(0xFF1B2A4A)
                                  .withValues(alpha: 0.08),
                              blurRadius: 10,
                              offset: const Offset(0, 2),
                            ),
                          ],
                        ),
                        alignment: Alignment.center,
                        child: Text(
                          cat.icon,
                          style: const TextStyle(fontSize: 22),
                        ),
                      ),
                      const SizedBox(height: 5),
                      Text(
                        cat.name,
                        maxLines: 1,
                        overflow: TextOverflow.ellipsis,
                        style: const TextStyle(
                          fontSize: 11,
                          fontWeight: FontWeight.w500,
                        ),
                      ),
                    ],
                  ),
                ),
              );
            },
          ),
        ),
        const SizedBox(height: 14),
        SectionHeader(
          title: 'Top tutors near you',
          actionLabel: 'See all →',
          onAction: onOpenResults,
        ),
        const SizedBox(height: 10),
        if (state.isBusy && topTutors.isEmpty)
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 20),
            child: Center(child: CircularProgressIndicator()),
          )
        else if (topTutors.isEmpty)
          AppCard(
            child: Column(
              children: [
                const Text(
                  'No verified tutors found for this filter yet.',
                  style: TextStyle(fontSize: 13.5, color: AppColors.muted),
                ),
                const SizedBox(height: 10),
                AppButton(
                  label: 'Post a requirement instead',
                  variant: AppButtonVariant.soft,
                  onPressed: onOpenPost,
                ),
              ],
            ),
          )
        else
          ...topTutors.map(
            (t) => Padding(
              padding: const EdgeInsets.only(bottom: 12),
              child: TutorProfileCard(
                tutor: t,
                onTap: () => onOpenTutor(t),
              ),
            ),
          ),
        AppCard(
          color: accent.tint,
          borderColor: accent.primary,
          child: Row(
            children: [
              const Text('📣', style: TextStyle(fontSize: 24)),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Can’t decide? Let tutors come to you.',
                      style: AppTheme.headingStyle(fontSize: 14),
                    ),
                    const SizedBox(height: 2),
                    const Text(
                      'Post what you need — matched tutors bid within minutes.',
                      style: TextStyle(fontSize: 12, color: AppColors.muted),
                    ),
                  ],
                ),
              ),
              const SizedBox(width: 8),
              AppButton(
                label: 'Post',
                small: true,
                onPressed: onOpenPost,
              ),
            ],
          ),
        ),
      ],
    );
  }
}
