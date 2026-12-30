import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';
import 'parent_sheets.dart';

class ParentMyTutorsScreen extends StatelessWidget {
  final AppState state;
  final Widget bottomNav;

  const ParentMyTutorsScreen({
    super.key,
    required this.state,
    required this.bottomNav,
  });

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.parent);
    final bookings = state.myBookings;

    return HeroSheetScaffold(
      bottomNavigationBar: bottomNav,
      heroContent: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text('My tutors', style: AppTheme.headingStyle(fontSize: 20)),
          const SizedBox(height: 3),
          Text(
            bookings.isEmpty
                ? 'No bookings yet'
                : '${bookings.length} active booking(s)',
            style: const TextStyle(fontSize: 12.5, color: AppColors.mutedLight),
          ),
        ],
      ),
      sheetChildren: [
        if (state.isBusy && bookings.isEmpty)
          const Padding(
            padding: EdgeInsets.symmetric(vertical: 24),
            child: Center(child: CircularProgressIndicator()),
          )
        else if (bookings.isEmpty)
          const AppCard(
            child: Text(
              'You have no demo bookings yet. Explore tutors and book a free demo to see your timeline here.',
              textAlign: TextAlign.center,
              style: TextStyle(fontSize: 13.5, color: AppColors.muted),
            ),
          )
        else
          ...bookings.map((b) {
            final bookingId =
                int.tryParse(b['booking_id']?.toString() ?? '') ?? 1;
            final tutorName = (b['tutor_name'] ?? 'Tutor').toString();
            final subject = (b['subject'] ?? 'Tuition').toString();
            final slot = (b['slot'] ?? '5:00 pm').toString();
            final date = (b['date'] ?? 'Upcoming').toString();
            final status = (b['status'] ?? 'requested').toString();

            return Padding(
              padding: const EdgeInsets.only(bottom: 12),
              child: AppCard(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Row(
                      mainAxisAlignment: MainAxisAlignment.spaceBetween,
                      children: [
                        Expanded(
                          child: Text(
                            '$subject · $tutorName',
                            style: AppTheme.headingStyle(fontSize: 15),
                          ),
                        ),
                        TagBadge(
                          label: status.toUpperCase(),
                          tone: status == 'completed'
                              ? TutorTagTone.green
                              : TutorTagTone.orange,
                          accent: accent,
                        ),
                      ],
                    ),
                    const SizedBox(height: 6),
                    Text(
                      '$date · $slot',
                      style: const TextStyle(
                        fontSize: 12.5,
                        color: AppColors.muted,
                      ),
                    ),
                    const SizedBox(height: 12),
                    Row(
                      children: [
                        Expanded(
                          child: AppButton(
                            label: 'Done — mark & rate',
                            variant: AppButtonVariant.soft,
                            onPressed: () => showRateSessionSheet(
                              context,
                              state,
                              bookingId: bookingId,
                            ),
                          ),
                        ),
                        const SizedBox(width: 8),
                        Expanded(
                          child: AppButton(
                            label: 'Reschedule',
                            variant: AppButtonVariant.ghost,
                            onPressed: () async {
                              final tomorrow = DateTime.now().add(
                                const Duration(days: 1),
                              );
                              final iso =
                                  '${tomorrow.year.toString().padLeft(4, '0')}-${tomorrow.month.toString().padLeft(2, '0')}-${tomorrow.day.toString().padLeft(2, '0')}';
                              try {
                                await state.rescheduleBooking(
                                  bookingId: bookingId,
                                  newDate: iso,
                                  newSlot: '6:00 pm',
                                );
                                if (context.mounted) {
                                  showAppToast(
                                    context,
                                    'Rescheduled to $iso 6:00 pm',
                                  );
                                }
                              } catch (e) {
                                if (context.mounted) {
                                  showAppToast(context, e.toString());
                                }
                              }
                            },
                          ),
                        ),
                        const SizedBox(width: 8),
                        AppButton(
                          label: 'Cancel',
                          small: true,
                          variant: AppButtonVariant.ghost,
                          onPressed: () async {
                            try {
                              await state.cancelBooking(bookingId);
                              if (context.mounted) {
                                showAppToast(context, 'Booking cancelled');
                              }
                            } catch (e) {
                              if (context.mounted) {
                                showAppToast(context, e.toString());
                              }
                            }
                          },
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            );
          }),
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
                        text: 'Payments & wallet',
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
      ],
    );
  }
}
