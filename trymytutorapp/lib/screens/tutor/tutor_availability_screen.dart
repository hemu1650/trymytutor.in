import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class TutorAvailabilityScreen extends StatelessWidget {
  final AppState state;
  final VoidCallback onBack;

  const TutorAvailabilityScreen({
    super.key,
    required this.state,
    required this.onBack,
  });

  static const _days = ['M', 'T', 'W', 'T', 'F', 'S', 'S'];
  static const _times = ['5 pm', '6 pm', '7 pm'];
  static const _radii = [3, 6, 10, 15];

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.tutor);

    return HeroSheetScaffold(
      accentHero: true,
      accentColor: AppColors.green,
      heroContent: Row(
        children: [
          BackPillButton(onTap: onBack, onAccent: true),
          const SizedBox(width: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'When & how far',
                  style: AppTheme.headingStyle(
                    fontSize: 19,
                    color: Colors.white,
                  ),
                ),
                Text(
                  'More slots + wider radius = more leads',
                  style: TextStyle(
                    fontSize: 12,
                    color: Colors.white.withValues(alpha: 0.85),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
      sheetChildren: [
        const SectionHeader(title: 'Quick presets'),
        const SizedBox(height: 8),
        SingleChildScrollView(
          scrollDirection: Axis.horizontal,
          child: Row(
            children: [
              PillChip(
                label: '🌆 Evenings',
                selected: state.availabilityPreset == 'Evenings',
                accent: accent,
                onTap: () {
                  state.applyAvailabilityPreset('Evenings');
                  showAppToast(context, 'Evenings 5–8 pm painted');
                },
              ),
              const SizedBox(width: 8),
              PillChip(
                label: '🛋️ Weekends',
                selected: state.availabilityPreset == 'Weekends',
                accent: accent,
                onTap: () {
                  state.applyAvailabilityPreset('Weekends');
                  showAppToast(context, 'Sat–Sun painted');
                },
              ),
              const SizedBox(width: 8),
              PillChip(
                label: '🌅 Mornings',
                selected: state.availabilityPreset == 'Mornings',
                accent: accent,
                onTap: () {
                  state.applyAvailabilityPreset('Mornings');
                  showAppToast(context, 'Mornings painted');
                },
              ),
              const SizedBox(width: 8),
              PillChip(
                label: 'Clear',
                selected: state.availabilityPreset == 'Clear',
                accent: accent,
                onTap: () {
                  state.applyAvailabilityPreset('Clear');
                  showAppToast(context, 'Cleared');
                },
              ),
            ],
          ),
        ),
        const SizedBox(height: 13),
        AppCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SectionHeader(title: 'Fine-tune — tap cells'),
              const SizedBox(height: 10),
              Row(
                children: [
                  const SizedBox(width: 46),
                  ..._days.map(
                    (d) => Expanded(
                      child: Center(
                        child: Text(
                          d,
                          style: AppTheme.headingStyle(fontSize: 11),
                        ),
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 4),
              ...List.generate(_times.length, (r) {
                return Padding(
                  padding: const EdgeInsets.only(bottom: 4),
                  child: Row(
                    children: [
                      SizedBox(
                        width: 46,
                        child: Text(
                          _times[r],
                          style: const TextStyle(
                            fontSize: 11,
                            color: AppColors.muted,
                          ),
                        ),
                      ),
                      ...List.generate(7, (c) {
                        final on = state.availabilityGrid[r][c];
                        return Expanded(
                          child: Padding(
                            padding: const EdgeInsets.symmetric(horizontal: 2),
                            child: InkWell(
                              onTap: () => state.toggleAvailabilityCell(r, c),
                              borderRadius: BorderRadius.circular(6),
                              child: Container(
                                height: 26,
                                decoration: BoxDecoration(
                                  color: on ? AppColors.green : AppColors.card,
                                  borderRadius: BorderRadius.circular(6),
                                  border: Border.all(
                                    color: on ? AppColors.green : AppColors.line,
                                    width: 1.5,
                                  ),
                                ),
                              ),
                            ),
                          ),
                        );
                      }),
                    ],
                  ),
                );
              }),
            ],
          ),
        ),
        const SizedBox(height: 13),
        AppCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SectionHeader(title: 'Travel radius'),
              const SizedBox(height: 10),
              Wrap(
                spacing: 8,
                runSpacing: 8,
                children: _radii
                    .map(
                      (km) => PillChip(
                        label: '$km km',
                        selected: state.travelRadiusKm == km,
                        accent: accent,
                        onTap: () => state.setTravelRadius(km),
                      ),
                    )
                    .toList(),
              ),
              const SizedBox(height: 8),
              Text(
                'At ${state.travelRadiusKm} km you match ~${state.travelRadiusKm * 3} leads/week in Kalkaji. Beyond 7 km, +₹50 per 3 km is added to your price automatically.',
                style: const TextStyle(
                  fontSize: 12,
                  color: AppColors.muted,
                  height: 1.45,
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 16),
        AppButton(
          label: 'Save & back to checklist',
          accentColor: AppColors.green,
          onPressed: () async {
            final hasAnySlot = state.availabilityGrid.any(
              (row) => row.any((cell) => cell),
            );
            if (!hasAnySlot) {
              showAppToast(context, 'Select at least 1 available time slot');
              return;
            }
            try {
              await state.saveTutorAvailability();
              if (!context.mounted) return;
              onBack();
              showAppToast(context, 'Saved — 75% complete');
            } catch (e) {
              if (context.mounted) showAppToast(context, e.toString());
            }
          },
        ),
      ],
    );
  }
}
