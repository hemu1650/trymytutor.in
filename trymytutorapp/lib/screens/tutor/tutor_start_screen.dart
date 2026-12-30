import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/validators.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class TutorStartScreen extends StatefulWidget {
  final AppState state;
  final VoidCallback onVerified;

  const TutorStartScreen({
    super.key,
    required this.state,
    required this.onVerified,
  });

  @override
  State<TutorStartScreen> createState() => _TutorStartScreenState();
}

class _TutorStartScreenState extends State<TutorStartScreen> {
  final _formKey = GlobalKey<FormState>();
  final _nameController = TextEditingController();
  final _phoneController = TextEditingController();
  final _otpController = TextEditingController();
  bool _submitting = false;
  String? _info;
  String? _error;

  @override
  void dispose() {
    _nameController.dispose();
    _phoneController.dispose();
    _otpController.dispose();
    super.dispose();
  }

  Future<void> _sendOtp() async {
    if (_submitting) return;
    final phoneErr = Validators.validatePhone(_phoneController.text);
    if (phoneErr != null) {
      setState(() => _error = phoneErr);
      return;
    }
    setState(() {
      _submitting = true;
      _error = null;
      _info = null;
    });
    try {
      final msg = await widget.state.sendOtp(
        phone: _phoneController.text,
        role: 'tutor',
      );
      if (mounted) setState(() => _info = msg);
    } catch (e) {
      if (mounted) setState(() => _error = e.toString());
    } finally {
      if (mounted) setState(() => _submitting = false);
    }
  }

  Future<void> _verifyAndLogin() async {
    if (_submitting) return;
    if (!(_formKey.currentState?.validate() ?? false)) return;
    final otp = _otpController.text.trim();
    setState(() {
      _submitting = true;
      _error = null;
    });
    try {
      final msg = await widget.state.loginWithOtp(
        phone: _phoneController.text,
        otp: otp,
        role: 'tutor',
        name: _nameController.text.trim(),
      );
      if (!mounted) return;
      widget.onVerified();
      showAppToast(context, msg);
    } catch (e) {
      if (mounted) setState(() => _error = e.toString());
    } finally {
      if (mounted) setState(() => _submitting = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.bg,
      body: Column(
        children: [
          Expanded(
            child: Container(
              width: double.infinity,
              color: AppColors.green,
              padding: EdgeInsets.fromLTRB(
                20,
                MediaQuery.of(context).padding.top + 20,
                20,
                36,
              ),
              child: Center(
                child: SingleChildScrollView(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                  const BrandLogo(
                    lightText: true,
                    fontSize: 23,
                    suffix: 'for tutors',
                  ),
                  const SizedBox(height: 18),
                  RichText(
                    text: TextSpan(
                      style: AppTheme.headingStyle(
                        fontSize: 26,
                        fontWeight: FontWeight.w900,
                        color: Colors.white,
                        height: 1.25,
                      ),
                      children: const [
                        TextSpan(text: 'Teach what you love.\n'),
                        TextSpan(
                          text: 'We bring the students.',
                          style: TextStyle(color: AppColors.saffron),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 14),
                  const Text(
                    'Verified leads near you · you set the rate · free to bid.',
                    style: TextStyle(
                      color: Color(0xFFD6EFE4),
                      fontSize: 14,
                      height: 1.45,
                    ),
                  ),
                  const SizedBox(height: 14),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: [
                      _TutorHeroTag('📍 Leads within your radius'),
                      _TutorHeroTag('⚡ Bid in one tap'),
                    ],
                  ),
                ],
              ),
            ),
          ),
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
                MediaQuery.of(context).padding.bottom + 12,
              ),
              child: Form(
                key: _formKey,
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    Text(
                      'Your name (new tutors)',
                      style: AppTheme.headingStyle(fontSize: 13),
                    ),
                    const SizedBox(height: 7),
                    TextFormField(
                      controller: _nameController,
                      decoration: const InputDecoration(
                        hintText: 'e.g. Rakesh Sharma',
                      ),
                      validator: (v) =>
                          Validators.validateName(v, required: false, maxLen: 50),
                    ),
                    const SizedBox(height: 10),
                    Text(
                      'Phone number',
                      style: AppTheme.headingStyle(fontSize: 13),
                    ),
                    const SizedBox(height: 7),
                    Row(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Expanded(
                          child: TextFormField(
                            controller: _phoneController,
                            keyboardType: TextInputType.phone,
                            decoration: const InputDecoration(
                              hintText: '10-digit mobile (e.g. 9811223355)',
                            ),
                            validator: Validators.validatePhone,
                          ),
                        ),
                        const SizedBox(width: 8),
                        AppButton(
                          label: _submitting ? '...' : 'Send OTP',
                          small: true,
                          variant: AppButtonVariant.soft,
                          accentColor: AppColors.green,
                          accentTint: AppColors.greenTint,
                          accentDark: AppColors.greenDark,
                          onPressed: _sendOtp,
                        ),
                      ],
                    ),
                    const SizedBox(height: 10),
                    TextFormField(
                      controller: _otpController,
                      keyboardType: TextInputType.number,
                      maxLength: 6,
                      decoration: const InputDecoration(
                        hintText: 'Enter 6-digit OTP',
                        counterText: '',
                      ),
                      validator: Validators.validateOtp,
                    ),
                  if (_info != null) ...[
                    const SizedBox(height: 8),
                    Text(
                      _info!,
                      style: const TextStyle(
                        fontSize: 12.5,
                        color: AppColors.ok,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ],
                  if (_error != null) ...[
                    const SizedBox(height: 8),
                    Text(
                      _error!,
                      style: const TextStyle(
                        fontSize: 12.5,
                        color: AppColors.bad,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ],
                  const SizedBox(height: 12),
                  AppButton(
                    label: _submitting
                        ? 'Verifying…'
                        : 'Start teaching — verify OTP',
                    accentColor: AppColors.green,
                    onPressed: _verifyAndLogin,
                  ),
                  const SizedBox(height: 12),
                  GestureDetector(
                    onTap: () => widget.state.setRole(UserRole.parent),
                    child: RichText(
                      textAlign: TextAlign.center,
                      text: const TextSpan(
                        style: TextStyle(fontSize: 12.5, color: AppColors.muted),
                        children: [
                          TextSpan(text: 'Looking for a tutor instead? '),
                          TextSpan(
                            text: 'Switch →',
                            style: TextStyle(
                              color: AppColors.green,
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
          ),
        ],
      ),
    );
  }
}

class _TutorHeroTag extends StatelessWidget {
  final String text;
  const _TutorHeroTag(this.text);

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 5),
      decoration: BoxDecoration(
        color: Colors.white.withValues(alpha: 0.16),
        borderRadius: BorderRadius.circular(999),
      ),
      child: Text(
        text,
        style: const TextStyle(
          fontSize: 11,
          fontWeight: FontWeight.w700,
          color: Colors.white,
        ),
      ),
    );
  }
}
