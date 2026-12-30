import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class TutorTodayScreen extends StatelessWidget {
  final AppState state;
  final Widget bottomNav;

  const TutorTodayScreen({
    super.key,
    required this.state,
    required this.bottomNav,
  });

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.tutor);
    final now = DateTime.now();
    const wds = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    const mons = [
      'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
      'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec',
    ];
    final todayStr = '${wds[now.weekday - 1]} ${now.day} ${mons[now.month - 1]}';

    return HeroSheetScaffold(
      accentHero: true,
      accentColor: AppColors.green,
      bottomNavigationBar: bottomNav,
      heroContent: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'Today · $todayStr',
            style: AppTheme.headingStyle(fontSize: 20, color: Colors.white),
          ),
          const SizedBox(height: 3),
          Text(
            state.agenda.isEmpty
                ? 'No sessions scheduled today'
                : '${state.agenda.length} session(s) scheduled today',
            style: TextStyle(
              fontSize: 12.5,
              color: Colors.white.withValues(alpha: 0.85),
            ),
          ),
        ],
      ),
      sheetChildren: [
        if (state.isBusy && state.agenda.isEmpty)
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 24),
            child: Center(child: CircularProgressIndicator()),
          )
        else if (state.agenda.isEmpty)
          const AppCard(
            child: Text(
              'No demos or classes scheduled for today yet.',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 13.5, color: AppColors.muted),
            ),
          ),
        ...state.agenda.map(
          (item) => Padding(
            padding: const EdgeInsets.only(bottom: 12),
            child: AppCard(
              child: Column(
                children: [
                  Row(
                    children: [
                      Column(
                        children: [
                          Text(
                            item.time,
                            style: AppTheme.headingStyle(
                              fontSize: 17,
                              fontWeight: FontWeight.w800,
                            ),
                          ),
                          Text(
                            item.period,
                            style: const TextStyle(
                              fontSize: 11,
                              color: AppColors.muted,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(width: 12),
                      Container(
                        width: 3,
                        height: 44,
                        decoration: BoxDecoration(
                          color: item.isDemo
                              ? AppColors.saffron
                              : AppColors.green,
                          borderRadius: BorderRadius.circular(3),
                        ),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              item.title,
                              style: AppTheme.headingStyle(fontSize: 14.5),
                            ),
                            Text(
                              item.subtitle,
                              style: const TextStyle(
                                fontSize: 12,
                                color: AppColors.muted,
                              ),
                            ),
                          ],
                        ),
                      ),
                      TagBadge(
                        label: item.isCompleted ? 'Done ✓' : item.badgeLabel,
                        tone: item.isDemo
                            ? TutorTagTone.accent
                            : TutorTagTone.green,
                        accent: accent,
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  if (item.isDemo)
                    Row(
                      children: [
                        Expanded(
                          child: AppButton(
                            label: item.isCompleted
                                ? 'Demo marked done ✓'
                                : 'Mark demo done',
                            accentColor: AppColors.green,
                            onPressed: () {
                              state.markAgendaDemoDone(item.id);
                              showAppToast(
                                context,
                                'Demo complete — parent asked to rate ✓',
                              );
                            },
                          ),
                        ),
                        const SizedBox(width: 10),
                        Expanded(
                          child: AppButton(
                            label: 'Move',
                            variant: AppButtonVariant.ghost,
                            accentColor: AppColors.green,
                            onPressed: () =>
                                showAppToast(context, 'Reschedule sent'),
                          ),
                        ),
                      ],
                    )
                  else
                    AppButton(
                      label: 'Dispute',
                      variant: AppButtonVariant.ghost,
                      accentColor: AppColors.green,
                      onPressed: () => showAppToast(
                        context,
                        'Noted — team will call (tickets in Phase 2)',
                      ),
                    ),
                ],
              ),
            ),
          ),
        ),
        Opacity(
          opacity: 0.6,
          child: AppCard(
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                RichText(
                  text: const TextSpan(
                    style: TextStyle(fontSize: 12.5, color: AppColors.muted),
                    children: [
                      TextSpan(
                        text: 'Today’s earnings',
                        style: TextStyle(
                          fontWeight: FontWeight.w700,
                          color: AppColors.ink,
                        ),
                      ),
                      TextSpan(text: ' — Phase 2'),
                    ],
                  ),
                ),
                TagBadge(
                  label: 'SOON',
                  tone: TutorTagTone.slate,
                  accent: accent,
                ),
              ],
            ),
          ),
        ),
      ],
    );
  }
}
