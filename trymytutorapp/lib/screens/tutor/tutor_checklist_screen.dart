import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class TutorChecklistScreen extends StatelessWidget {
  final AppState state;
  final VoidCallback onOpenSubjects;
  final VoidCallback onOpenAvailability;
  final VoidCallback onGoLive;

  const TutorChecklistScreen({
    super.key,
    required this.state,
    required this.onOpenSubjects,
    required this.onOpenAvailability,
    required this.onGoLive,
  });

  @override
  Widget build(BuildContext context) {
    final pct = state.tutorCompletionPercent;

    return HeroSheetScaffold(
      accentHero: true,
      accentColor: AppColors.green,
      heroContent: Column(
        children: [
          Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Get LIVE in 4 steps',
                      style: AppTheme.headingStyle(
                        fontSize: 19,
                        color: Colors.white,
                      ),
                    ),
                    Text(
                      'Do them in any order — we save as you go',
                      style: TextStyle(
                        fontSize: 12,
                        color: Colors.white.withValues(alpha: 0.85),
                      ),
                    ),
                  ],
                ),
              ),
              MatchRing(
                percent: pct,
                color: Colors.white,
                trackColor: Colors.white.withValues(alpha: 0.25),
                textColor: Colors.white,
                transparentInner: true,
              ),
            ],
          ),
          const SizedBox(height: 14),
          ClipRRect(
            borderRadius: BorderRadius.circular(8),
            child: LinearProgressIndicator(
              value: pct / 100.0,
              minHeight: 10,
              backgroundColor: Colors.white.withValues(alpha: 0.25),
              valueColor: const AlwaysStoppedAnimation<Color>(Colors.white),
            ),
          ),
        ],
      ),
      sheetChildren: [
        _ChecklistTile(
          emoji: '👤',
          title: 'Basics & rate',
          subtitle: '${state.userName} · ₹${state.tutorHourlyRate}/hr',
          done: state.basicsDone,
          onTap: () => showAppToast(context, 'Basics saved ✓'),
        ),
        const SizedBox(height: 12),
        _ChecklistTile(
          emoji: '📐',
          title: 'Subjects, classes & boards',
          subtitle:
              '${state.selectedSubjects.join(", ")} · ${state.selectedClasses.isEmpty ? "None" : "${state.selectedClasses.first}–${state.selectedClasses.last}"} · ${state.selectedBoards.join("/")}',
          done: state.subjectsDone,
          onTap: onOpenSubjects,
        ),
        const SizedBox(height: 12),
        _ChecklistTile(
          emoji: '🗓️',
          title: 'Availability & radius',
          subtitle: state.availabilityDone
              ? '${state.availabilityPreset} · ${state.travelRadiusKm} km radius'
              : '2 min — when and how far you’ll teach',
          done: state.availabilityDone,
          onTap: onOpenAvailability,
        ),
        const SizedBox(height: 12),
        _ChecklistTile(
          emoji: '📜',
          title: 'Agreement check',
          subtitle: state.agreementDone
              ? 'Completed — team will call within 48 hrs'
              : '5 quick questions, then we call you within 48 hrs',
          done: state.agreementDone,
          onTap: () {
            state.completeAgreement();
            showAppToast(context, '5 quick questions on the tutor agreement ✓');
          },
        ),
        const SizedBox(height: 12),
        Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: AppColors.greenTint,
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: AppColors.line),
          ),
          child: RichText(
            text: const TextSpan(
              style: TextStyle(
                fontSize: 13,
                color: AppColors.greenDark,
                height: 1.5,
              ),
              children: [
                TextSpan(
                  text: 'While you wait: ',
                  style: TextStyle(fontWeight: FontWeight.w700),
                ),
                TextSpan(
                  text:
                      '2 Maths leads matched your area this week. Finish setup to see them.',
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 14),
        AppButton(
          label: 'Simulate: go LIVE',
          accentColor: AppColors.green,
          onPressed: () {
            onGoLive();
            showAppToast(context, 'Simulating: interview passed → LIVE 🎉');
          },
        ),
      ],
    );
  }
}

class _ChecklistTile extends StatelessWidget {
  final String emoji;
  final String title;
  final String subtitle;
  final bool done;
  final VoidCallback onTap;

  const _ChecklistTile({
    required this.emoji,
    required this.title,
    required this.subtitle,
    required this.done,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    return Opacity(
      opacity: done ? 0.65 : 1.0,
      child: AppCard(
        onTap: onTap,
        padding: const EdgeInsets.all(15),
        child: Row(
          children: [
            Container(
              width: 42,
              height: 42,
              decoration: BoxDecoration(
                color: AppColors.greenTint,
                borderRadius: BorderRadius.circular(14),
              ),
              alignment: Alignment.center,
              child: Text(emoji, style: const TextStyle(fontSize: 18)),
            ),
            const SizedBox(width: 13),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(title, style: AppTheme.headingStyle(fontSize: 14.5)),
                  Text(
                    subtitle,
                    style: const TextStyle(
                      fontSize: 12,
                      color: AppColors.muted,
                    ),
                  ),
                ],
              ),
            ),
            const SizedBox(width: 8),
            Text(
              done ? '✅' : '›',
              style: const TextStyle(fontSize: 17),
            ),
          ],
        ),
      ),
    );
  }
}
