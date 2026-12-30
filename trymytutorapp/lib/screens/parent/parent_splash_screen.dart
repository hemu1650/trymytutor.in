import 'dart:async';
import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';
import '../../widgets/splash_scene.dart';
import 'parent_sheets.dart';

class ParentSplashScreen extends StatefulWidget {
  final AppState state;
  final VoidCallback onExploreGuest;

  const ParentSplashScreen({
    super.key,
    required this.state,
    required this.onExploreGuest,
  });

  @override
  State<ParentSplashScreen> createState() => _ParentSplashScreenState();
}

class _ParentSplashScreenState extends State<ParentSplashScreen> {
  bool _showFirstTagline = true;
  Timer? _timer;

  @override
  void initState() {
    super.initState();
    _timer = Timer.periodic(const Duration(seconds: 4), (_) {
      if (mounted) {
        setState(() => _showFirstTagline = !_showFirstTagline);
      }
    });
  }

  @override
  void dispose() {
    _timer?.cancel();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.bg,
      body: Column(
        children: [
          Expanded(
            child: Stack(
              children: [
                Container(
                  color: AppColors.backdrop,
                  width: double.infinity,
                  height: double.infinity,
                ),
                const Positioned.fill(child: SplashScene()),
                SafeArea(
                  bottom: false,
                  child: Padding(
                    padding: const EdgeInsets.fromLTRB(20, 16, 20, 36),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(
                          mainAxisAlignment: MainAxisAlignment.spaceBetween,
                          children: [
                            const BrandLogo(fontSize: 24),
                            // Quick role switcher for demoing all 3 roles
                            PopupMenuButton<UserRole>(
                              onSelected: widget.state.setRole,
                              tooltip: 'Switch role',
                              child: Container(
                                padding: const EdgeInsets.symmetric(
                                  horizontal: 10,
                                  vertical: 5,
                                ),
                                decoration: BoxDecoration(
                                  color: Colors.black.withValues(alpha: 0.05),
                                  borderRadius: BorderRadius.circular(999),
                                  border: Border.all(color: AppColors.line),
                                ),
                                child: const Text(
                                  'Parent ▾',
                                  style: TextStyle(
                                    fontSize: 11.5,
                                    fontWeight: FontWeight.w600,
                                  ),
                                ),
                              ),
                              itemBuilder: (_) => const [
                                PopupMenuItem(
                                  value: UserRole.parent,
                                  child: Text('Parent / Student'),
                                ),
                                PopupMenuItem(
                                  value: UserRole.tutor,
                                  child: Text('Tutor'),
                                ),
                              ],
                            ),
                          ],
                        ),
                        const SizedBox(height: 28),
                        RichText(
                          text: TextSpan(
                            style: AppTheme.headingStyle(
                              fontSize: 26,
                              fontWeight: FontWeight.w900,
                              height: 1.22,
                            ),
                            children: const [
                              TextSpan(text: 'A great tutor '),
                              TextSpan(
                                text: 'at your door',
                                style: TextStyle(color: AppColors.saffron),
                              ),
                              TextSpan(text: ' or '),
                              TextSpan(
                                text: 'on your screen.',
                                style: TextStyle(color: AppColors.green),
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(height: 14),
                        AnimatedSwitcher(
                          duration: const Duration(milliseconds: 500),
                          child: _showFirstTagline
                              ? RichText(
                                  key: const ValueKey('rotA'),
                                  text: TextSpan(
                                    style: AppTheme.bodyStyle(
                                      fontSize: 14.5,
                                      fontWeight: FontWeight.w600,
                                      color: const Color(0xFF444444),
                                    ),
                                    children: const [
                                      TextSpan(
                                        text: 'The simplest way to hire ',
                                      ),
                                      TextSpan(
                                        text: 'Teacher',
                                        style: TextStyle(
                                          color: AppColors.saffronDark,
                                        ),
                                      ),
                                    ],
                                  ),
                                )
                              : RichText(
                                  key: const ValueKey('rotB'),
                                  text: TextSpan(
                                    style: AppTheme.bodyStyle(
                                      fontSize: 14.5,
                                      fontWeight: FontWeight.w600,
                                      color: const Color(0xFF444444),
                                    ),
                                    children: const [
                                      TextSpan(text: 'improve your grades. '),
                                      TextSpan(
                                        text: 'learn new skills',
                                        style: TextStyle(
                                          color: AppColors.green,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                        ),
                        const Spacer(),
                        const Text(
                          '49,673 verified tutors · free demo class · pay only for sessions you take.',
                          style: TextStyle(
                            color: AppColors.mutedLight,
                            fontSize: 13.5,
                            height: 1.45,
                          ),
                        ),
                        const SizedBox(height: 10),
                        Wrap(
                          spacing: 8,
                          runSpacing: 6,
                          children: [
                            _HeroBadge('✓ Verified & interviewed'),
                            _HeroBadge('✓ Free demo'),
                          ],
                        ),
                      ],
                    ),
                  ),
                ),
              ],
            ),
          ),
          Transform.translate(
            offset: const Offset(0, -18),
            child: Container(
              decoration: const BoxDecoration(
                color: AppColors.bg,
                borderRadius: BorderRadius.vertical(top: Radius.circular(26)),
              ),
              padding: EdgeInsets.fromLTRB(
                18,
                18,
                18,
                MediaQuery.of(context).padding.bottom + 8,
              ),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                children: [
                  AppButton(
                    label: 'Explore tutors near me',
                    onPressed: () {
                      widget.onExploreGuest();
                      showAppToast(
                        context,
                        'Browsing as guest — sign in when you book',
                      );
                    },
                  ),
                  const SizedBox(height: 10),
                  AppButton(
                    label: 'I have an account',
                    variant: AppButtonVariant.ghost,
                    onPressed: () => showAuthSheet(
                      context,
                      widget.state,
                      onVerified: widget.onExploreGuest,
                    ),
                  ),
                  const SizedBox(height: 10),
                  GestureDetector(
                    onTap: () => widget.state.setRole(UserRole.tutor),
                    child: RichText(
                      text: const TextSpan(
                        style: TextStyle(fontSize: 12.5, color: AppColors.muted),
                        children: [
                          TextSpan(text: 'Want to teach? '),
                          TextSpan(
                            text: 'Become a tutor →',
                            style: TextStyle(
                              color: AppColors.saffron,
                              fontWeight: FontWeight.w700,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ],
      ),
    );
  }
}

class _HeroBadge extends StatelessWidget {
  final String text;
  const _HeroBadge(this.text);

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: Colors.black.withValues(alpha: 0.06),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Text(
        text,
        style: const TextStyle(
          fontSize: 11,
          fontWeight: FontWeight.w700,
          color: AppColors.ink,
        ),
      ),
    );
  }
}
