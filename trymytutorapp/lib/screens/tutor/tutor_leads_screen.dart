import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class TutorLeadsScreen extends StatelessWidget {
  final AppState state;
  final ValueChanged<TutorLead> onOpenLead;
  final Widget bottomNav;

  const TutorLeadsScreen({
    super.key,
    required this.state,
    required this.onOpenLead,
    required this.bottomNav,
  });

  @override
  Widget build(BuildContext context) {
    final activeLeads = state.leads.where((l) => !l.isSkipped).toList();
    final skippedLeads = state.leads.where((l) => l.isSkipped).toList();

    return HeroSheetScaffold(
      accentHero: true,
      accentColor: AppColors.green,
      bottomNavigationBar: bottomNav,
      heroContent: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Leads for you',
                      style: AppTheme.headingStyle(
                        fontSize: 19,
                        color: Colors.white,
                      ),
                    ),
                    Text(
                      'Rakesh · LIVE · Kalkaji + ${state.travelRadiusKm} km',
                      style: TextStyle(
                        fontSize: 12,
                        color: Colors.white.withValues(alpha: 0.85),
                      ),
                    ),
                  ],
                ),
              ),
              Container(
                padding: const EdgeInsets.symmetric(
                  horizontal: 10,
                  vertical: 4,
                ),
                decoration: BoxDecoration(
                  color: Colors.white.withValues(alpha: 0.16),
                  borderRadius: BorderRadius.circular(999),
                ),
                child: const Text(
                  '★ 4.9',
                  style: TextStyle(
                    fontSize: 11.5,
                    fontWeight: FontWeight.w700,
                    color: Colors.white,
                  ),
                ),
              ),
            ],
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              _LeadStat(value: '${activeLeads.length}', label: 'new leads'),
              const SizedBox(width: 22),
              const _LeadStat(value: '~10 m', label: 'your reply time'),
              const SizedBox(width: 22),
              const _LeadStat(value: '92%', label: 'demo → hire'),
            ],
          ),
        ],
      ),
      sheetChildren: [
        if (state.isBusy && state.leads.isEmpty)
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 24),
            child: Center(child: CircularProgressIndicator()),
          )
        else if (activeLeads.isEmpty && skippedLeads.isEmpty)
          const AppCard(
            child: Text(
              'No leads matched your profile yet. Check back soon or expand your travel radius.',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 13.5, color: AppColors.muted),
            ),
          ),
        ...activeLeads.map(
          (lead) => Padding(
            padding: const EdgeInsets.only(bottom: 12),
            child: AppCard(
              onTap: () => onOpenLead(lead),
              padding: const EdgeInsets.all(15),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      MatchRing(
                        percent: lead.matchPercent,
                        color: AppColors.green,
                        textColor: AppColors.greenDark,
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              lead.title,
                              style: AppTheme.headingStyle(fontSize: 15.5),
                            ),
                            Text(
                              lead.subtitle,
                              style: const TextStyle(
                                fontSize: 12,
                                color: AppColors.muted,
                              ),
                            ),
                            if (lead.slotFit.isNotEmpty)
                              Text(
                                lead.slotFit,
                                style: TextStyle(
                                  fontSize: 12,
                                  color: lead.matchPercent >= 85
                                      ? AppColors.ok
                                      : AppColors.muted,
                                  fontWeight: lead.matchPercent >= 85
                                      ? FontWeight.w700
                                      : FontWeight.w400,
                                ),
                              ),
                          ],
                        ),
                      ),
                      const SizedBox(width: 8),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.end,
                        children: [
                          Text(
                            lead.budgetRange,
                            style: AppTheme.headingStyle(
                              fontSize: 15.5,
                              fontWeight: FontWeight.w900,
                            ),
                          ),
                          const Text(
                            'their budget',
                            style: TextStyle(
                              fontSize: 11,
                              color: AppColors.muted,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                  if (lead.slaTimer != null || lead.isBidPlaced) ...[
                    const SizedBox(height: 11),
                    Row(
                      children: [
                        if (lead.slaTimer != null)
                          Expanded(
                            child: Container(
                              padding: const EdgeInsets.symmetric(
                                horizontal: 10,
                                vertical: 5,
                              ),
                              decoration: BoxDecoration(
                                color: AppColors.warnBg,
                                borderRadius: BorderRadius.circular(999),
                              ),
                              child: Text(
                                lead.slaTimer!,
                                style: const TextStyle(
                                  fontSize: 11,
                                  fontWeight: FontWeight.w700,
                                  color: AppColors.warnText,
                                ),
                              ),
                            ),
                          ),
                        const SizedBox(width: 8),
                        AppButton(
                          label: lead.isBidPlaced ? 'Bid ₹450 ✓' : 'Bid ₹450',
                          small: true,
                          accentColor: AppColors.green,
                          onPressed: () => onOpenLead(lead),
                        ),
                      ],
                    ),
                  ],
                ],
              ),
            ),
          ),
        ),
        ...skippedLeads.map(
          (lead) => Opacity(
            opacity: 0.6,
            child: AppCard(
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Expanded(
                    child: Text(
                      '${lead.title} — ${lead.subtitle}',
                      style: const TextStyle(fontSize: 13),
                    ),
                  ),
                  GestureDetector(
                    onTap: () {
                      state.toggleSkipLead(lead.id, false);
                      showAppToast(context, 'Restored');
                    },
                    child: const Text(
                      'Undo',
                      style: TextStyle(
                        color: AppColors.green,
                        fontSize: 13,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                ],
              ),
            ),
          ),
        ),
      ],
    );
  }
}

class _LeadStat extends StatelessWidget {
  final String value;
  final String label;

  const _LeadStat({required this.value, required this.label});

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          value,
          style: AppTheme.headingStyle(
            fontSize: 20,
            fontWeight: FontWeight.w900,
            color: Colors.white,
          ),
        ),
        Text(
          label,
          style: TextStyle(
            fontSize: 12,
            color: Colors.white.withValues(alpha: 0.85),
          ),
        ),
      ],
    );
  }
}
