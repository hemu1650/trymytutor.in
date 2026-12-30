import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';
import 'parent_sheets.dart';

class ParentAuctionScreen extends StatelessWidget {
  final AppState state;
  final VoidCallback onBack;
  final ValueChanged<TutorModel> onOpenTutor;
  final VoidCallback onDemoBooked;

  const ParentAuctionScreen({
    super.key,
    required this.state,
    required this.onBack,
    required this.onOpenTutor,
    required this.onDemoBooked,
  });

  static const _sorts = ['Best match', 'Lowest price', 'Top rated'];

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.parent);
    final bids = [...state.auctionBids];
    if (state.selectedAuctionSort == 'Lowest price') {
      bids.sort((a, b) => a.bidAmount.compareTo(b.bidAmount));
    } else if (state.selectedAuctionSort == 'Top rated') {
      bids.sort((a, b) => b.rating.compareTo(a.rating));
    }

    return HeroSheetScaffold(
      accentHero: true,
      accentColor: AppColors.saffron,
      heroContent: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              BackPillButton(onTap: onBack, onAccent: true),
              const SizedBox(width: 10),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Your bids — live',
                      style: AppTheme.headingStyle(
                        fontSize: 19,
                        color: Colors.white,
                      ),
                    ),
                    Text(
                      'Maths · Class 10 · Mon/Wed/Fri 5 pm',
                      style: TextStyle(
                        fontSize: 12,
                        color: Colors.white.withValues(alpha: 0.85),
                      ),
                    ),
                  ],
                ),
              ),
              LocPillButton(
                label: '⏱ Batch 2 in ${state.auctionBatchCountdownMin} min',
                onAccent: true,
                onTap: () => state.loadAuctionBids(),
              ),
            ],
          ),
          const SizedBox(height: 16),
          Row(
            children: [
              _AuctionMetric(
                value: '${state.auctionBidsCount}',
                label: 'bids in',
              ),
              const SizedBox(width: 22),
              _AuctionMetric(
                value: '₹${state.auctionAvgBid}',
                label: 'average /hr',
              ),
              const SizedBox(width: 22),
              _AuctionMetric(
                value: '${state.auctionNotifiedCount}',
                label: 'tutors notified',
              ),
            ],
          ),
        ],
      ),
      sheetChildren: [
        SizedBox(
          height: 40,
          child: ListView.separated(
            scrollDirection: Axis.horizontal,
            itemCount: _sorts.length,
            separatorBuilder: (_, _) => const SizedBox(width: 8),
            itemBuilder: (_, i) {
              final s = _sorts[i];
              return PillChip(
                label: s,
                selected: state.selectedAuctionSort == s,
                accent: accent,
                onTap: () => state.setAuctionSort(s),
              );
            },
          ),
        ),
        const SizedBox(height: 13),
        ...bids.map((bid) {
          final tutor = state.tutors.firstWhere(
            (t) => t.id == bid.tutorId,
            orElse: () => state.tutors.first,
          );
          final avatarBg = bid.avatarBg ?? accent.tint;
          final avatarFg = bid.avatarTextColor ?? accent.dark;

          return Padding(
            padding: const EdgeInsets.only(bottom: 12),
            child: AppCard(
              padding: const EdgeInsets.all(15),
              child: Column(
                children: [
                  Row(
                    children: [
                      Stack(
                        clipBehavior: Clip.none,
                        children: [
                          Container(
                            width: 56,
                            height: 56,
                            decoration: BoxDecoration(
                              shape: BoxShape.circle,
                              color: avatarBg,
                            ),
                            alignment: Alignment.center,
                            child: Text(
                              bid.initials,
                              style: AppTheme.headingStyle(
                                fontSize: 18,
                                color: avatarFg,
                              ),
                            ),
                          ),
                          Positioned(
                            right: -2,
                            bottom: -2,
                            child: Container(
                              width: 18,
                              height: 18,
                              decoration: BoxDecoration(
                                shape: BoxShape.circle,
                                color: AppColors.ok,
                                border: Border.all(
                                  color: Colors.white,
                                  width: 2,
                                ),
                              ),
                              alignment: Alignment.center,
                              child: const Text(
                                '✓',
                                style: TextStyle(
                                  color: Colors.white,
                                  fontSize: 10,
                                  fontWeight: FontWeight.bold,
                                ),
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Wrap(
                              spacing: 6,
                              crossAxisAlignment: WrapCrossAlignment.center,
                              children: [
                                Text(
                                  bid.tutorName,
                                  style: AppTheme.headingStyle(fontSize: 15.5),
                                ),
                                if (bid.isInHouse)
                                  TagBadge(
                                    label: 'In-house',
                                    tone: TutorTagTone.accent,
                                    accent: accent,
                                  ),
                              ],
                            ),
                            const SizedBox(height: 2),
                            RichText(
                              text: TextSpan(
                                style: const TextStyle(
                                  fontSize: 12.5,
                                  color: AppColors.muted,
                                ),
                                children: [
                                  TextSpan(
                                    text: '★ ${bid.rating}',
                                    style: const TextStyle(
                                      color: AppColors.warn,
                                      fontWeight: FontWeight.w700,
                                    ),
                                  ),
                                  TextSpan(text: ' · ${bid.tagline}'),
                                ],
                              ),
                            ),
                          ],
                        ),
                      ),
                      Column(
                        crossAxisAlignment: CrossAxisAlignment.end,
                        children: [
                          Text(
                            '₹${bid.bidAmount}',
                            style: AppTheme.headingStyle(
                              fontSize: 17,
                              fontWeight: FontWeight.w900,
                            ),
                          ),
                          Text(
                            bid.deltaLabel,
                            style: const TextStyle(
                              fontSize: 11,
                              color: AppColors.muted,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      Expanded(
                        child: AppButton(
                          label: 'Book free demo',
                          variant: AppButtonVariant.soft,
                          onPressed: () => showBookDemoSheet(
                            context,
                            state,
                            tutor,
                            onBooked: onDemoBooked,
                          ),
                        ),
                      ),
                      const SizedBox(width: 10),
                      Expanded(
                        child: AppButton(
                          label: 'Profile',
                          variant: AppButtonVariant.ghost,
                          onPressed: () => onOpenTutor(tutor),
                        ),
                      ),
                    ],
                  ),
                ],
              ),
            ),
          );
        }),
        Container(
          padding: const EdgeInsets.all(16),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: AppColors.line, width: 1.5),
          ),
          child: const Text(
            '🔔 New bids land here live — we’ll also ping you. Batch 3 goes out if you haven’t booked by then.',
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 12.5,
              color: AppColors.muted,
              height: 1.45,
            ),
          ),
        ),
      ],
    );
  }
}

class _AuctionMetric extends StatelessWidget {
  final String value;
  final String label;

  const _AuctionMetric({required this.value, required this.label});

  @override
  Widget build(BuildContext context) {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Text(
          value,
          style: AppTheme.headingStyle(
            fontSize: 22,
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
