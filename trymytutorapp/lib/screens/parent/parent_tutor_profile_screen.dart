import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';
import 'parent_sheets.dart';

class ParentTutorProfileScreen extends StatelessWidget {
  final AppState state;
  final TutorModel tutor;
  final VoidCallback onBack;
  final VoidCallback onDemoBooked;

  const ParentTutorProfileScreen({
    super.key,
    required this.state,
    required this.tutor,
    required this.onBack,
    required this.onDemoBooked,
  });

  @override
  Widget build(BuildContext context) {
    return HeroSheetScaffold(
      accentHero: true,
      accentColor: AppColors.saffron,
      heroContent: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              BackPillButton(onTap: onBack, onAccent: true),
              LocPillButton(
                label: '↗ Share',
                onAccent: true,
                onTap: () => showAppToast(context, 'Shared'),
              ),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Stack(
                clipBehavior: Clip.none,
                children: [
                  Container(
                    width: 68,
                    height: 68,
                    decoration: BoxDecoration(
                      color: Colors.white.withValues(alpha: 0.18),
                      borderRadius: BorderRadius.circular(22),
                    ),
                    alignment: Alignment.center,
                    child: Text(
                      tutor.initials,
                      style: AppTheme.headingStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.w900,
                        color: Colors.white,
                      ),
                    ),
                  ),
                  Positioned(
                    right: -4,
                    bottom: -4,
                    child: Container(
                      width: 22,
                      height: 22,
                      decoration: BoxDecoration(
                        shape: BoxShape.circle,
                        color: AppColors.ok,
                        border: Border.all(color: Colors.white, width: 2),
                      ),
                      alignment: Alignment.center,
                      child: const Text(
                        '✓',
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 11,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      tutor.name,
                      style: AppTheme.headingStyle(
                        fontSize: 20,
                        color: Colors.white,
                      ),
                    ),
                    const SizedBox(height: 3),
                    Text(
                      tutor.educationAndLocation,
                      style: TextStyle(
                        fontSize: 12,
                        color: Colors.white.withValues(alpha: 0.88),
                      ),
                    ),
                    const SizedBox(height: 7),
                    Wrap(
                      spacing: 6,
                      runSpacing: 6,
                      children: [
                        _HeroChip('★ ${tutor.rating} · ${tutor.reviewCount}'),
                        _HeroChip('${tutor.studentsCount} students'),
                        if (tutor.isInHouse) _HeroChip('In-house'),
                      ],
                    ),
                  ],
                ),
              ),
            ],
          ),
        ],
      ),
      sheetChildren: [
        Row(
          children: [
            Expanded(
              child: StatBox(
                value: '${tutor.hireRatePercent}%',
                label: 'demo → hire',
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: StatBox(
                value: '~${tutor.replyMinutes} m',
                label: 'reply time',
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: StatBox(
                value: '${tutor.attendancePercent}%',
                label: 'attendance',
              ),
            ),
          ],
        ),
        const SizedBox(height: 13),
        AppCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SectionHeader(title: 'About'),
              const SizedBox(height: 8),
              Text(
                tutor.bio,
                style: const TextStyle(fontSize: 13.5, height: 1.5),
              ),
              const Divider(height: 22),
              KeyValueRow(label: 'Teaches', value: tutor.teachesSummary),
              KeyValueRow(
                label: 'Slots near your 5 pm',
                value: '${tutor.matchingSlotsLabel} ✓',
              ),
            ],
          ),
        ),
        const SizedBox(height: 13),
        AppCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              SectionHeader(
                title: 'Reviews (${tutor.reviewCount})',
                actionLabel: 'All →',
                onAction: () => showAppToast(context, 'All reviews'),
              ),
              const SizedBox(height: 10),
              if (tutor.reviews.isEmpty)
                const Text(
                  'Verified tutor with high student satisfaction.',
                  style: TextStyle(fontSize: 13, color: AppColors.muted),
                )
              else
                ...List.generate(tutor.reviews.length, (i) {
                  final r = tutor.reviews[i];
                  return Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      if (i > 0) const Divider(height: 18),
                      Text(
                        '${"★" * r.stars} “${r.quote}”',
                        style: AppTheme.headingStyle(fontSize: 13.5),
                      ),
                      const SizedBox(height: 2),
                      Text(
                        '${r.author} · ${r.duration}',
                        style: const TextStyle(
                          fontSize: 12,
                          color: AppColors.muted,
                        ),
                      ),
                    ],
                  );
                }),
            ],
          ),
        ),
      ],
      stickyFooter: Container(
        padding: EdgeInsets.fromLTRB(
          18,
          12,
          18,
          MediaQuery.of(context).padding.bottom + 14,
        ),
        decoration: const BoxDecoration(
          color: AppColors.bg,
          border: Border(top: BorderSide(color: AppColors.line)),
        ),
        child: Row(
          children: [
            Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              mainAxisSize: MainAxisSize.min,
              children: [
                Text(
                  '₹${tutor.hourlyRate}/hr',
                  style: AppTheme.headingStyle(
                    fontSize: 18,
                    fontWeight: FontWeight.w900,
                  ),
                ),
                const Text(
                  'demo is free',
                  style: TextStyle(fontSize: 11.5, color: AppColors.muted),
                ),
              ],
            ),
            const SizedBox(width: 16),
            Expanded(
              child: AppButton(
                label: 'Book free demo',
                onPressed: () => showBookDemoSheet(
                  context,
                  state,
                  tutor,
                  onBooked: onDemoBooked,
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

class _HeroChip extends StatelessWidget {
  final String label;
  const _HeroChip(this.label);

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.16),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Text(
        label,
        style: const TextStyle(
          fontSize: 11,
          fontWeight: FontWeight.w700,
          color: Colors.white,
        ),
      ),
    );
  }
}
