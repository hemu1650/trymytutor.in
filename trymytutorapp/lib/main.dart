import 'package:material_ui/material_ui.dart';
import 'core/theme/app_theme.dart';
import 'models/models.dart';
import 'screens/parent/parent_auction_screen.dart';
import 'screens/parent/parent_chat_screen.dart';
import 'screens/parent/parent_home_screen.dart';
import 'screens/parent/parent_my_tutors_screen.dart';
import 'screens/parent/parent_post_requirement_screen.dart';
import 'screens/parent/parent_profile_screen.dart';
import 'screens/parent/parent_results_screen.dart';
import 'screens/parent/parent_sheets.dart';
import 'screens/parent/parent_splash_screen.dart';
import 'screens/parent/parent_tutor_profile_screen.dart';
import 'screens/tutor/tutor_availability_screen.dart';
import 'screens/tutor/tutor_checklist_screen.dart';
import 'screens/tutor/tutor_lead_detail_screen.dart';
import 'screens/tutor/tutor_leads_screen.dart';
import 'screens/tutor/tutor_me_screen.dart';
import 'screens/tutor/tutor_start_screen.dart';
import 'screens/tutor/tutor_subjects_screen.dart';
import 'screens/tutor/tutor_today_screen.dart';
import 'state/app_state.dart';
import 'widgets/common_widgets.dart';

void main() {
  runApp(const TryMyTutorApp());
}

class TryMyTutorApp extends StatefulWidget {
  const TryMyTutorApp({super.key});

  @override
  State<TryMyTutorApp> createState() => _TryMyTutorAppState();
}

class _TryMyTutorAppState extends State<TryMyTutorApp> {
  final AppState _state = AppState();

  @override
  void dispose() {
    _state.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return AnimatedBuilder(
      animation: _state,
      builder: (context, _) {
        return MaterialApp(
          title: 'TryMyTutor',
          debugShowCheckedModeBanner: false,
          theme: AppTheme.buildTheme(_state.role),
          home: _RootShell(state: _state),
        );
      },
    );
  }
}

enum _ParentSubRoute { none, results, tutorProfile, postRequirement, auction }

enum _TutorSubRoute { none, checklist, subjects, availability, leadDetail }

class _RootShell extends StatefulWidget {
  final AppState state;

  const _RootShell({required this.state});

  @override
  State<_RootShell> createState() => _RootShellState();
}

class _RootShellState extends State<_RootShell> {
  _ParentSubRoute _parentSub = _ParentSubRoute.none;
  _TutorSubRoute _tutorSub = _TutorSubRoute.none;

  @override
  Widget build(BuildContext context) {
    final s = widget.state;

    switch (s.role) {
      case UserRole.tutor:
        return _buildTutorFlow(s);
      case UserRole.parent:
        return _buildParentFlow(s);
    }
  }

  Future<void> _requireParentAuth(
    AppState s,
    VoidCallback onAuthorized,
  ) async {
    if (s.isSignedIn) {
      onAuthorized();
      return;
    }
    final ok = await showAuthSheet(context, s);
    if (ok && mounted) {
      onAuthorized();
    }
  }

  Widget _buildParentFlow(AppState s) {
    if (!s.parentEntered) {
      return ParentSplashScreen(
        state: s,
        onExploreGuest: () {
          setState(() => _parentSub = _ParentSubRoute.none);
          s.enterParentApp();
          s.loadCategories();
          s.loadTutors();
        },
      );
    }

    switch (_parentSub) {
      case _ParentSubRoute.results:
        return ParentResultsScreen(
          state: s,
          onBack: () => setState(() => _parentSub = _ParentSubRoute.none),
          onOpenTutor: (TutorModel t) {
            s.selectTutor(t);
            setState(() => _parentSub = _ParentSubRoute.tutorProfile);
          },
          onDemoBooked: () => setState(() {
            _parentSub = _ParentSubRoute.none;
            s.setParentTab(1);
          }),
        );
      case _ParentSubRoute.tutorProfile:
        final tutor = s.selectedTutor;
        if (tutor == null) {
          return ParentResultsScreen(
            state: s,
            onBack: () => setState(() => _parentSub = _ParentSubRoute.none),
            onOpenTutor: (TutorModel t) {
              s.selectTutor(t);
              setState(() => _parentSub = _ParentSubRoute.tutorProfile);
            },
            onDemoBooked: () => setState(() {
              _parentSub = _ParentSubRoute.none;
              s.setParentTab(1);
            }),
          );
        }
        return ParentTutorProfileScreen(
          state: s,
          tutor: tutor,
          onBack: () => setState(() => _parentSub = _ParentSubRoute.results),
          onDemoBooked: () => setState(() {
            _parentSub = _ParentSubRoute.none;
            s.setParentTab(1);
          }),
        );
      case _ParentSubRoute.postRequirement:
        return ParentPostRequirementScreen(
          state: s,
          onBack: () => setState(() => _parentSub = _ParentSubRoute.none),
          onPosted: () => setState(() => _parentSub = _ParentSubRoute.auction),
        );
      case _ParentSubRoute.auction:
        return ParentAuctionScreen(
          state: s,
          onBack: () => setState(() => _parentSub = _ParentSubRoute.none),
          onOpenTutor: (TutorModel t) {
            s.selectTutor(t);
            setState(() => _parentSub = _ParentSubRoute.tutorProfile);
          },
          onDemoBooked: () => setState(() {
            _parentSub = _ParentSubRoute.none;
            s.setParentTab(1);
          }),
        );
      case _ParentSubRoute.none:
        break;
    }

    final nav = ParentBottomNav(
      currentIndex: s.parentTab,
      myTutorsBadge: s.myBookings.length,
      onTapTab: (i) {
        if (i == 0) {
          s.setParentTab(0);
        } else {
          _requireParentAuth(s, () => s.setParentTab(i));
        }
      },
      onTapPostFab: () => _requireParentAuth(
        s,
        () => setState(() => _parentSub = _ParentSubRoute.postRequirement),
      ),
    );

    switch (s.parentTab) {
      case 0:
        return ParentHomeScreen(
          state: s,
          bottomNav: nav,
          onOpenResults: () =>
              setState(() => _parentSub = _ParentSubRoute.results),
          onOpenTutor: (t) {
            s.selectTutor(t);
            setState(() => _parentSub = _ParentSubRoute.tutorProfile);
          },
          onOpenPost: () => _requireParentAuth(
            s,
            () => setState(() => _parentSub = _ParentSubRoute.postRequirement),
          ),
        );
      case 1:
        return ParentMyTutorsScreen(state: s, bottomNav: nav);
      case 2:
        return ParentChatScreen(
          state: s,
          onBack: () => s.setParentTab(0),
        );
      case 3:
      default:
        return ParentProfileScreen(state: s, bottomNav: nav);
    }
  }

  Widget _buildTutorFlow(AppState s) {
    if (!s.isSignedIn || s.tutorId <= 0) {
      return TutorStartScreen(
        state: s,
        onVerified: () {
          setState(() {
            _tutorSub =
                s.tutorIsLive ? _TutorSubRoute.none : _TutorSubRoute.checklist;
          });
          s.loadTutorChecklist();
        },
      );
    }

    switch (_tutorSub) {
      case _TutorSubRoute.checklist:
        return TutorChecklistScreen(
          state: s,
          onOpenSubjects: () =>
              setState(() => _tutorSub = _TutorSubRoute.subjects),
          onOpenAvailability: () =>
              setState(() => _tutorSub = _TutorSubRoute.availability),
          onGoLive: () {
            s.goLiveAsTutor();
            setState(() {
              _tutorSub = _TutorSubRoute.none;
              s.setTutorTab(0);
            });
          },
        );
      case _TutorSubRoute.subjects:
        return TutorSubjectsScreen(
          state: s,
          onBack: () => setState(() {
            _tutorSub =
                s.tutorIsLive ? _TutorSubRoute.none : _TutorSubRoute.checklist;
          }),
        );
      case _TutorSubRoute.availability:
        return TutorAvailabilityScreen(
          state: s,
          onBack: () => setState(() {
            _tutorSub =
                s.tutorIsLive ? _TutorSubRoute.none : _TutorSubRoute.checklist;
          }),
        );
      case _TutorSubRoute.leadDetail:
        final lead = s.selectedLead;
        if (lead == null) {
          setState(() => _tutorSub = _TutorSubRoute.none);
          return const SizedBox.shrink();
        }
        return TutorLeadDetailScreen(
          state: s,
          lead: lead,
          onBack: () => setState(() => _tutorSub = _TutorSubRoute.none),
          onBidPlaced: () => setState(() {
            _tutorSub = _TutorSubRoute.none;
            s.setTutorTab(1);
          }),
        );
      case _TutorSubRoute.none:
        break;
    }

    final activeLeadsCount = s.leads.where((l) => !l.isSkipped).length;
    final nav = TutorBottomNav(
      currentIndex: s.tutorTab,
      leadsBadge: activeLeadsCount,
      onTapTab: (i) => s.setTutorTab(i),
    );

    switch (s.tutorTab) {
      case 0:
        return TutorLeadsScreen(
          state: s,
          bottomNav: nav,
          onOpenLead: (lead) {
            s.selectLead(lead);
            setState(() => _tutorSub = _TutorSubRoute.leadDetail);
          },
        );
      case 1:
        return TutorTodayScreen(state: s, bottomNav: nav);
      case 2:
        return ParentChatScreen(
          state: s,
          onBack: () => s.setTutorTab(0),
        );
      case 3:
      default:
        return TutorMeScreen(
          state: s,
          bottomNav: nav,
          onOpenAvailability: () =>
              setState(() => _tutorSub = _TutorSubRoute.availability),
          onOpenSubjects: () =>
              setState(() => _tutorSub = _TutorSubRoute.subjects),
        );
    }
  }
}
