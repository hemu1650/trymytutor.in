import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';
import 'parent_sheets.dart';

class ParentResultsScreen extends StatelessWidget {
  final AppState state;
  final VoidCallback onBack;
  final ValueChanged<TutorModel> onOpenTutor;
  final VoidCallback onDemoBooked;

  const ParentResultsScreen({
    super.key,
    required this.state,
    required this.onBack,
    required this.onOpenTutor,
    required this.onDemoBooked,
  });

  static const _filters = [
    'Best match',
    '≤ 3 km',
    '★ 4.5+',
    '≤ ₹500',
    'Female',
    'Evenings',
    '8+ yrs',
  ];

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.parent);
    final tutors = state.filteredTutors;

    return HeroSheetScaffold(
      heroContent: Row(
        children: [
          BackPillButton(onTap: onBack),
          const SizedBox(width: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  state.searchQuery.isNotEmpty
                      ? '${state.searchQuery} tutors'
                      : (state.selectedCategory.isNotEmpty
                          ? '${state.selectedCategory} tutors'
                          : 'Tutors near you'),
                  style: AppTheme.headingStyle(fontSize: 19),
                ),
                Text(
                  '${tutors.length} verified · sorted by ${state.selectedResultsFilter.toLowerCase()}',
                  style: const TextStyle(
                    fontSize: 12,
                    color: AppColors.mutedLight,
                  ),
                ),
              ],
            ),
          ),
          LocPillButton(
            label: '🗺️ Map',
            onTap: () => showAppToast(context, 'Map view — phase 2 nicety'),
          ),
        ],
      ),
      sheetChildren: [
        TextField(
          decoration: InputDecoration(
            hintText: 'Search subject (e.g. Maths, Physics, Guitar)…',
            prefixIcon: const Icon(Icons.search, color: AppColors.muted),
            contentPadding: const EdgeInsets.symmetric(
              horizontal: 16,
              vertical: 10,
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
          onSubmitted: state.setSearchQuery,
        ),
        const SizedBox(height: 10),
        SizedBox(
          height: 40,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            itemCount: _filters.length,
            separatorBuilder: (_, _) => const SizedBox(width: 8),
            itemBuilder: (_, i) {
              final f = _filters[i];
              return PillChip(
                label: f,
                selected: state.selectedResultsFilter == f,
                accent: accent,
                onTap: () => state.setResultsFilter(f),
              );
            },
          ),
        ),
        const SizedBox(height: 13),
        if (state.isBusy && tutors.isEmpty)
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 24),
            child: Center(child: CircularProgressIndicator()),
          )
        else if (tutors.isEmpty)
          const AppCard(
            child: Text(
              'No tutors matched this filter. Try clearing filters or posting a requirement.',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 13.5, color: AppColors.muted),
            ),
          )
        else
          ...tutors.map(
            (t) => Padding(
              padding: const EdgeInsets.only(bottom: 12),
              child: TutorProfileCard(
                tutor: t,
                showTravelFee: true,
                showSlotsMatch: true,
                onTap: () => onOpenTutor(t),
                onBookDemo: () => showBookDemoSheet(
                  context,
                  state,
                  t,
                  onBooked: onDemoBooked,
                ),
              ),
            ),
          ),
        const SizedBox(height: 4),
        const Text(
          'Travel beyond 7 km adds ₹50 per 3 km — shown on every card, no surprises.',
          textAlign: TextAlign.center,
          style: TextStyle(fontSize: 12, color: AppColors.muted),
        ),
      ],
    );
  }
}
