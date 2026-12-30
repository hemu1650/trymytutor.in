import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/validators.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class TutorMeScreen extends StatelessWidget {
  final AppState state;
  final VoidCallback onOpenAvailability;
  final VoidCallback onOpenSubjects;
  final Widget bottomNav;

  const TutorMeScreen({
    super.key,
    required this.state,
    required this.onOpenAvailability,
    required this.onOpenSubjects,
    required this.bottomNav,
  });

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.tutor);
    final name = state.userName;
    final parts = name.trim().split(RegExp(r'\s+'));
    final initials = parts.length >= 2
        ? '${parts.first[0]}${parts.last[0]}'.toUpperCase()
        : (name.isNotEmpty ? name[0].toUpperCase() : 'T');

    return HeroSheetScaffold(
      accentHero: true,
      accentColor: AppColors.green,
      bottomNavigationBar: bottomNav,
      heroContent: Row(
        children: [
          Container(
            width: 54,
            height: 54,
            decoration: BoxDecoration(
              color: Colors.white.withValues(alpha: 0.18),
              borderRadius: BorderRadius.circular(18),
            ),
            alignment: Alignment.center,
            child: Text(
              initials,
              style: AppTheme.headingStyle(
                fontSize: 19,
                fontWeight: FontWeight.w900,
                color: Colors.white,
              ),
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  name,
                  style: AppTheme.headingStyle(
                    fontSize: 18,
                    color: Colors.white,
                  ),
                ),
                Text(
                  '${state.tutorIsLive ? "LIVE" : "PENDING"} · ${state.selectedSubjects.join(", ")} · ${state.tutorAddress} + ${state.travelRadiusKm} km',
                  style: TextStyle(
                    fontSize: 12,
                    color: Colors.white.withValues(alpha: 0.85),
                  ),
                ),
              ],
            ),
          ),
          LocPillButton(
            label: 'Edit',
            onAccent: true,
            onTap: () => _showEditTutorProfileSheet(context),
          ),
        ],
      ),
      sheetChildren: [
        Row(
          children: [
            Expanded(
              child: StatBox(
                value: '${state.tutorStudentsCount}',
                label: 'students',
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: StatBox(
                value: '${state.tutorHireRate}%',
                label: 'demo → hire',
              ),
            ),
            const SizedBox(width: 10),
            Expanded(
              child: StatBox(
                value: '${state.tutorAttendance}%',
                label: 'attendance',
              ),
            ),
          ],
        ),
        const SizedBox(height: 12),
        AppCard(
          child: Column(
            children: [
              KeyValueRow(
                label: 'Availability & radius',
                value: '${state.availabilityPreset} · ${state.travelRadiusKm} km ›',
                onTap: onOpenAvailability,
              ),
              const Divider(height: 8),
              KeyValueRow(
                label: 'Subjects & classes',
                value: '${state.selectedSubjects.join(", ")} ›',
                onTap: onOpenSubjects,
              ),
              const Divider(height: 8),
              KeyValueRow(
                label: 'Hourly rate',
                value: '₹${state.tutorHourlyRate} ›',
                onTap: () => _showEditTutorProfileSheet(context),
              ),
            ],
          ),
        ),
        const SizedBox(height: 12),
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
                        text: 'Earnings & withdrawals',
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
        const SizedBox(height: 12),
        AppCard(
          child: Column(
            children: [
              KeyValueRow(
                label: '📞 Tutor support line',
                value: '›',
                onTap: () => showAppToast(context, 'Calling 9911-699699…'),
              ),
              const Divider(height: 8),
              KeyValueRow(
                label: 'Terms for tutors',
                value: '›',
                onTap: () => showAppToast(context, 'Terms for tutors'),
              ),
            ],
          ),
        ),
        const SizedBox(height: 12),
        AppCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SectionHeader(title: 'Account & Role'),
              const SizedBox(height: 10),
              AppButton(
                label: 'Switch to Parent / Student Mode',
                variant: AppButtonVariant.soft,
                accentColor: AppColors.saffron,
                accentTint: AppColors.saffronTint,
                accentDark: AppColors.saffronDark,
                onPressed: () => state.setRole(UserRole.parent),
              ),
              const SizedBox(height: 10),
              AppButton(
                label: 'Sign Out',
                variant: AppButtonVariant.ghost,
                accentColor: AppColors.bad,
                onPressed: () async {
                  await state.logout();
                  if (context.mounted) {
                    showAppToast(context, 'Signed out');
                  }
                },
              ),
            ],
          ),
        ),
      ],
    );
  }

  Future<void> _showEditTutorProfileSheet(BuildContext context) async {
    final nameCtrl = TextEditingController(text: state.userName);
    final rateCtrl =
        TextEditingController(text: state.tutorHourlyRate.toString());
    final addrCtrl = TextEditingController(text: state.tutorAddress);
    final bioCtrl = TextEditingController(text: state.tutorBio);
    final formKey = GlobalKey<FormState>();
    var saving = false;

    await showModalBottomSheet<void>(
      context: context,
      isScrollControlled: true,
      backgroundColor: AppColors.bg,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(26)),
      ),
      builder: (ctx) {
        return StatefulBuilder(
          builder: (ctx, setModalState) {
            return Padding(
              padding: EdgeInsets.fromLTRB(
                18,
                10,
                18,
                MediaQuery.of(ctx).viewInsets.bottom + 24,
              ),
              child: SingleChildScrollView(
                child: Form(
                  key: formKey,
                  child: Column(
                    mainAxisSize: MainAxisSize.min,
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      Center(
                        child: Container(
                          width: 44,
                          height: 5,
                          decoration: BoxDecoration(
                            color: const Color(0xFFCFD8E0),
                            borderRadius: BorderRadius.circular(5),
                          ),
                        ),
                      ),
                      const SizedBox(height: 12),
                      Text(
                        'Edit tutor profile',
                        style: AppTheme.headingStyle(fontSize: 17),
                      ),
                      const SizedBox(height: 12),
                      Text('Name', style: AppTheme.headingStyle(fontSize: 12.5)),
                      const SizedBox(height: 6),
                      TextFormField(
                        controller: nameCtrl,
                        validator: (v) =>
                            Validators.validateName(v, maxLen: 50),
                      ),
                      const SizedBox(height: 12),
                      Text(
                        'Hourly rate (₹)',
                        style: AppTheme.headingStyle(fontSize: 12.5),
                      ),
                      const SizedBox(height: 6),
                      TextFormField(
                        controller: rateCtrl,
                        keyboardType: TextInputType.number,
                        validator: Validators.validateHourlyRate,
                      ),
                      const SizedBox(height: 12),
                      Text(
                        'Address / Locality',
                        style: AppTheme.headingStyle(fontSize: 12.5),
                      ),
                      const SizedBox(height: 6),
                      TextFormField(
                        controller: addrCtrl,
                        validator: (v) => Validators.validateRequiredText(
                          v,
                          fieldName: 'Address',
                        ),
                      ),
                      const SizedBox(height: 12),
                      Text('About', style: AppTheme.headingStyle(fontSize: 12.5)),
                      const SizedBox(height: 6),
                      TextFormField(
                        controller: bioCtrl,
                        maxLines: 3,
                        validator: (v) => Validators.validateRequiredText(
                          v,
                          fieldName: 'About',
                          minLen: 10,
                          maxLen: 500,
                        ),
                      ),
                      const SizedBox(height: 16),
                      AppButton(
                        label: saving ? 'Saving…' : 'Save tutor profile',
                        accentColor: AppColors.green,
                        onPressed: () async {
                          if (saving) return;
                          if (!(formKey.currentState?.validate() ?? false)) {
                            return;
                          }
                          setModalState(() => saving = true);
                        try {
                          await state.updateTutorProfile(
                            name: nameCtrl.text.trim(),
                            hourlyRate:
                                int.tryParse(rateCtrl.text.trim()) ?? 450,
                            physicalAddress: addrCtrl.text.trim(),
                            aboutTutor: bioCtrl.text.trim(),
                          );
                          if (!ctx.mounted) return;
                          Navigator.of(ctx).pop();
                          if (context.mounted) {
                            showAppToast(context, 'Tutor profile updated ✓');
                          }
                        } catch (e) {
                          if (ctx.mounted) setModalState(() => saving = false);
                          if (context.mounted) {
                            showAppToast(context, e.toString());
                          }
                        }
                      },
                    ),
                  ],
                  ),
                ),
              ),
            );
          },
        );
      },
    );
  }
}
