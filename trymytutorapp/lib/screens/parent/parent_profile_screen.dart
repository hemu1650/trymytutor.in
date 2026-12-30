import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';
import 'parent_sheets.dart';

class ParentProfileScreen extends StatelessWidget {
  final AppState state;
  final Widget bottomNav;

  const ParentProfileScreen({
    super.key,
    required this.state,
    required this.bottomNav,
  });

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.parent);

    return HeroSheetScaffold(
      bottomNavigationBar: bottomNav,
      heroContent: Row(
        children: [
          Container(
            width: 54,
            height: 54,
            decoration: BoxDecoration(
              color: accent.tint,
              borderRadius: BorderRadius.circular(18),
            ),
            alignment: Alignment.center,
            child: Text(
              state.userName.isNotEmpty ? state.userName[0].toUpperCase() : 'N',
              style: AppTheme.headingStyle(
                fontSize: 20,
                fontWeight: FontWeight.w900,
                color: accent.dark,
              ),
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  state.userName,
                  style: AppTheme.headingStyle(fontSize: 18),
                ),
                Text(
                  '${state.userPhone} · ${state.location.split(',').first}',
                  style: const TextStyle(
                    fontSize: 12,
                    color: AppColors.mutedLight,
                  ),
                ),
              ],
            ),
          ),
          LocPillButton(
            label: 'Edit',
            onTap: () => showEditParentProfileSheet(context, state),
          ),
        ],
      ),
      sheetChildren: [
        AppCard(
          child: Column(
            children: [
              KeyValueRow(
                label: 'Student profile',
                value: '${state.classPref} · ${state.boardPref} ›',
                onTap: () => showEditParentProfileSheet(context, state),
              ),
              const Divider(height: 8),
              KeyValueRow(
                label: 'Preferences',
                value: 'Evenings · ${state.reqBudget} ›',
                onTap: () => showEditParentProfileSheet(context, state),
              ),
              const Divider(height: 8),
              KeyValueRow(
                label: 'Notifications',
                value: state.notificationsEnabled ? 'On ›' : 'Off ›',
                onTap: () {
                  state.toggleNotifications();
                  showAppToast(
                    context,
                    state.notificationsEnabled
                        ? 'Notifications turned ON'
                        : 'Notifications turned OFF',
                  );
                },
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
                        text: 'Wallet & payments',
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
                label: '📞 Talk to us — 9911-699699',
                value: '›',
                onTap: () => showAppToast(context, 'Calling +91-9911-699699…'),
              ),
              const Divider(height: 8),
              KeyValueRow(
                label: 'FAQ & policies',
                value: '›',
                onTap: () => showAppToast(context, 'FAQ & policies'),
              ),
              const Divider(height: 8),
              KeyValueRow(
                label: 'Rate the app',
                value: '›',
                onTap: () => showAppToast(context, 'Rate the app'),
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
                label: 'Switch to Tutor Mode',
                variant: AppButtonVariant.soft,
                accentColor: AppColors.green,
                accentTint: AppColors.greenTint,
                accentDark: AppColors.greenDark,
                onPressed: () => state.setRole(UserRole.tutor),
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
}
