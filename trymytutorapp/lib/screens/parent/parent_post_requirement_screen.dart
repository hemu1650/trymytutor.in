import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/validators.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class ParentPostRequirementScreen extends StatefulWidget {
  final AppState state;
  final VoidCallback onBack;
  final VoidCallback onPosted;

  const ParentPostRequirementScreen({
    super.key,
    required this.state,
    required this.onBack,
    required this.onPosted,
  });

  @override
  State<ParentPostRequirementScreen> createState() =>
      _ParentPostRequirementScreenState();
}

class _ParentPostRequirementScreenState
    extends State<ParentPostRequirementScreen> {
  final _formKey = GlobalKey<FormState>();
  late final TextEditingController _whatCtrl;
  late final TextEditingController _whenCtrl;
  late final TextEditingController _noteCtrl;
  late String _budget;
  bool _submitting = false;

  static const _budgets = ['₹250–350', '₹350–500', '₹500–800'];

  @override
  void initState() {
    super.initState();
    _whatCtrl = TextEditingController(text: widget.state.reqWhat);
    _whenCtrl = TextEditingController(text: widget.state.reqWhen);
    _noteCtrl = TextEditingController(text: widget.state.reqNote);
    _budget = widget.state.reqBudget;
  }

  @override
  void dispose() {
    _whatCtrl.dispose();
    _whenCtrl.dispose();
    _noteCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.parent);

    return HeroSheetScaffold(
      heroContent: Row(
        children: [
          BackPillButton(onTap: widget.onBack),
          const SizedBox(width: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Post a requirement',
                  style: AppTheme.headingStyle(fontSize: 19),
                ),
                const Text(
                  'Matched tutors bid within minutes — free',
                  style: TextStyle(fontSize: 12, color: AppColors.mutedLight),
                ),
              ],
            ),
          ),
        ],
      ),
      sheetChildren: [
        Form(
          key: _formKey,
          child: AppCard(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'What & for whom',
                  style: AppTheme.headingStyle(fontSize: 13),
                ),
                const SizedBox(height: 7),
                TextFormField(
                  controller: _whatCtrl,
                  decoration: const InputDecoration(
                    hintText: 'e.g. Maths · Class 10 · CBSE',
                  ),
                  validator: (v) => Validators.validateRequiredText(
                    v,
                    fieldName: 'Subject & class',
                  ),
                ),
                const SizedBox(height: 13),
                Text('When', style: AppTheme.headingStyle(fontSize: 13)),
                const SizedBox(height: 7),
                TextFormField(
                  controller: _whenCtrl,
                  decoration: const InputDecoration(
                    hintText: 'e.g. Mon / Wed / Fri · 5–6 pm',
                  ),
                  validator: (v) => Validators.validateRequiredText(
                    v,
                    fieldName: 'Timing',
                  ),
                ),
                const SizedBox(height: 13),
                Text(
                  'Budget per hour',
                  style: AppTheme.headingStyle(fontSize: 13),
                ),
                const SizedBox(height: 7),
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: _budgets
                      .map(
                        (b) => PillChip(
                          label: b,
                          selected: _budget == b,
                          accent: accent,
                          onTap: () => setState(() => _budget = b),
                        ),
                      )
                      .toList(),
                ),
                const SizedBox(height: 13),
                Text(
                  'One line for tutors',
                  style: AppTheme.headingStyle(fontSize: 13),
                ),
                const SizedBox(height: 7),
                TextFormField(
                  controller: _noteCtrl,
                  maxLines: 2,
                  maxLength: 250,
                  decoration: const InputDecoration(
                    hintText: 'Board exam in March — weak in trigonometry',
                    counterText: '',
                  ),
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 13),
        Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            color: accent.tint,
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: AppColors.line),
          ),
          child: RichText(
            text: TextSpan(
              style: TextStyle(
                fontSize: 13,
                color: accent.dark,
                height: 1.5,
              ),
              children: const [
                TextSpan(
                  text: 'What happens next: ',
                  style: TextStyle(fontWeight: FontWeight.w700),
                ),
                TextSpan(
                  text:
                      'top 10 matched tutors are pinged now, +10 each hour. Expect first bids in ~15 minutes. You can keep 3 posts open.',
                ),
              ],
            ),
          ),
        ),
        const SizedBox(height: 18),
        AppButton(
          label: _submitting ? 'Posting…' : 'Post — start receiving bids',
          onPressed: () async {
            if (_submitting) return;
            if (!(_formKey.currentState?.validate() ?? false)) return;
            setState(() => _submitting = true);
            try {
              await widget.state.postRequirement(
                what: _whatCtrl.text.trim(),
                when: _whenCtrl.text.trim(),
                budget: _budget,
                note: _noteCtrl.text.trim(),
              );
              if (!context.mounted) return;
              widget.onPosted();
              showAppToast(context, 'Posted! Notifying your top 10 matches');
            } catch (e) {
              if (context.mounted) showAppToast(context, e.toString());
            } finally {
              if (mounted) setState(() => _submitting = false);
            }
          },
        ),
      ],
    );
  }
}
