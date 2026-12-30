import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/validators.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class TutorLeadDetailScreen extends StatefulWidget {
  final AppState state;
  final TutorLead lead;
  final VoidCallback onBack;
  final VoidCallback onBidPlaced;

  const TutorLeadDetailScreen({
    super.key,
    required this.state,
    required this.lead,
    required this.onBack,
    required this.onBidPlaced,
  });

  @override
  State<TutorLeadDetailScreen> createState() => _TutorLeadDetailScreenState();
}

class _TutorLeadDetailScreenState extends State<TutorLeadDetailScreen> {
  final _customBidCtrl = TextEditingController();
  final _formKey = GlobalKey<FormState>();
  int _selectedBid = 450;
  bool _isCustom = false;

  @override
  void initState() {
    super.initState();
    _selectedBid = widget.lead.avgBid;
    _customBidCtrl.text = widget.lead.avgBid.toString();
  }

  @override
  void dispose() {
    _customBidCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.tutor);
    final avg = widget.lead.avgBid;
    final options = [
      (avg - 30, '₹${avg - 30}', false),
      (avg, '₹$avg — at avg', false),
      (avg + 30, '₹${avg + 30}', false),
      (0, 'Custom', true),
    ];

    final effectiveBid = _isCustom
        ? (int.tryParse(_customBidCtrl.text.trim()) ?? _selectedBid)
        : _selectedBid;

    return HeroSheetScaffold(
      accentHero: true,
      accentColor: AppColors.green,
      heroContent: Row(
        children: [
          BackPillButton(onTap: widget.onBack, onAccent: true),
          const SizedBox(width: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  widget.lead.title,
                  style: AppTheme.headingStyle(
                    fontSize: 19,
                    color: Colors.white,
                  ),
                ),
                Text(
                  widget.lead.batchLabel,
                  style: TextStyle(
                    fontSize: 12,
                    color: Colors.white.withValues(alpha: 0.85),
                  ),
                ),
              ],
            ),
          ),
          MatchRing(
            percent: widget.lead.matchPercent,
            color: Colors.white,
            trackColor: Colors.white.withValues(alpha: 0.25),
            textColor: Colors.white,
            transparentInner: true,
          ),
        ],
      ),
      sheetChildren: [
        AppCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SectionHeader(title: 'Why you match'),
              const SizedBox(height: 6),
              KeyValueRow(
                label: '✓ Subject & class',
                value: widget.lead.title,
              ),
              KeyValueRow(
                label: '✓ Location & timing',
                value: widget.lead.subtitle,
              ),
              KeyValueRow(
                label: '✓ Budget',
                value: widget.lead.budgetRange,
              ),
              KeyValueRow(
                label: '✓ Radius',
                value: '${widget.state.travelRadiusKm} km',
              ),
              const Divider(height: 16),
              Text(
                widget.lead.parentNote,
                style: const TextStyle(
                  fontSize: 12.5,
                  color: AppColors.muted,
                  height: 1.45,
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 13),
        AppCard(
          child: Form(
            key: _formKey,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const SectionHeader(title: 'Your bid'),
                const SizedBox(height: 12),
                Container(
                  height: 46,
                  decoration: BoxDecoration(
                    color: AppColors.greenTint,
                    borderRadius: BorderRadius.circular(13),
                  ),
                  child: LayoutBuilder(
                    builder: (_, constraints) {
                      final markX = constraints.maxWidth * 0.55;
                      return Stack(
                        children: [
                          Positioned(
                            left: markX,
                            top: 0,
                            bottom: 0,
                            child: Container(
                              width: 2,
                              color: AppColors.greenDark,
                            ),
                          ),
                          Positioned(
                            left: markX - 18,
                            top: 5,
                            child: Text(
                              'avg ₹${widget.lead.avgBid}',
                              style: const TextStyle(
                                fontSize: 10.5,
                                fontWeight: FontWeight.w700,
                                color: AppColors.greenDark,
                              ),
                            ),
                          ),
                          Positioned(
                            left: 8,
                            bottom: 5,
                            child: Text(
                              '₹${widget.lead.minBid}',
                              style: const TextStyle(
                                fontSize: 10.5,
                                fontWeight: FontWeight.w700,
                                color: AppColors.greenDark,
                              ),
                            ),
                          ),
                          Positioned(
                            right: 8,
                            bottom: 5,
                            child: Text(
                              '₹${widget.lead.maxBid}',
                              style: const TextStyle(
                                fontSize: 10.5,
                                fontWeight: FontWeight.w700,
                                color: AppColors.greenDark,
                              ),
                            ),
                          ),
                        ],
                      );
                    },
                  ),
                ),
                const SizedBox(height: 10),
                Wrap(
                  spacing: 8,
                  runSpacing: 8,
                  children: options
                      .map(
                        (o) => PillChip(
                          label: o.$2,
                          selected: o.$3
                              ? _isCustom
                              : (!_isCustom && _selectedBid == o.$1),
                          accent: accent,
                          onTap: () => setState(() {
                            if (o.$3) {
                              _isCustom = true;
                            } else {
                              _isCustom = false;
                              _selectedBid = o.$1;
                            }
                          }),
                        ),
                      )
                      .toList(),
                ),
                if (_isCustom) ...[
                  const SizedBox(height: 10),
                  TextFormField(
                    controller: _customBidCtrl,
                    keyboardType: TextInputType.number,
                    decoration: const InputDecoration(
                      labelText: 'Custom hourly bid (₹)',
                      hintText: 'e.g. 475',
                    ),
                    validator: Validators.validateHourlyRate,
                    onChanged: (_) => setState(() {}),
                  ),
                ],
                const SizedBox(height: 8),
                const Text(
                  'Bidding is free. One bid per lead — make it count. Parents see your rating and a line from your bio.',
                  style: TextStyle(
                    fontSize: 12,
                    color: AppColors.muted,
                    height: 1.45,
                  ),
                ),
              ],
            ),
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
            AppButton(
              label: 'Skip',
              variant: AppButtonVariant.ghost,
              small: true,
              accentColor: AppColors.green,
              onPressed: () async {
                try {
                  await widget.state.toggleSkipLead(widget.lead.id, true);
                  if (!context.mounted) return;
                  widget.onBack();
                  showAppToast(context, 'Skipped: not interested');
                } catch (e) {
                  if (context.mounted) showAppToast(context, e.toString());
                }
              },
            ),
            const SizedBox(width: 10),
            Expanded(
              child: AppButton(
                label: 'Place bid · ₹$effectiveBid',
                accentColor: AppColors.green,
                onPressed: () async {
                  if (_isCustom &&
                      !(_formKey.currentState?.validate() ?? false)) {
                    return;
                  }
                  try {
                    await widget.state.placeBidOnLead(
                      widget.lead.id,
                      effectiveBid,
                    );
                    if (!context.mounted) return;
                    widget.onBidPlaced();
                    showAppToast(
                      context,
                      'Bid ₹$effectiveBid placed — parent notified ✓',
                    );
                  } catch (e) {
                    if (context.mounted) showAppToast(context, e.toString());
                  }
                },
              ),
            ),
          ],
        ),
      ),
    );
  }
}
