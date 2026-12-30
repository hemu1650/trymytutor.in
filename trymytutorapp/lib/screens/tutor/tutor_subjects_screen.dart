import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class TutorSubjectsScreen extends StatefulWidget {
  final AppState state;
  final VoidCallback onBack;

  const TutorSubjectsScreen({
    super.key,
    required this.state,
    required this.onBack,
  });

  @override
  State<TutorSubjectsScreen> createState() => _TutorSubjectsScreenState();
}

class _TutorSubjectsScreenState extends State<TutorSubjectsScreen> {
  final _searchCtrl = TextEditingController();
  List<String> _academics = [
    'Maths',
    'Physics',
    'Chemistry',
    'Biology',
    'English',
    'Accounts',
  ];
  static const _classes = ['6', '7', '8', '9', '10', '11', '12'];
  static const _boards = ['CBSE', 'ICSE', 'State', 'IB'];

  @override
  void dispose() {
    _searchCtrl.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final state = widget.state;
    final accent = RoleAccent.forRole(UserRole.tutor);
    final query = _searchCtrl.text.trim().toLowerCase();
    final filtered = query.isEmpty
        ? _academics
        : _academics.where((s) => s.toLowerCase().contains(query)).toList();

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
                  'What do you teach?',
                  style: AppTheme.headingStyle(
                    fontSize: 19,
                    color: Colors.white,
                  ),
                ),
                Text(
                  'Pick from 200+ — same catalogue students search',
                  style: TextStyle(
                    fontSize: 12,
                    color: Colors.white.withValues(alpha: 0.85),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
      sheetChildren: [
        TextField(
          controller: _searchCtrl,
          decoration: InputDecoration(
            hintText: 'Search “Trigonometry”, “Guitar”, “IELTS”…',
            prefixIcon: const Icon(Icons.search, color: AppColors.muted),
            contentPadding: const EdgeInsets.symmetric(
              horizontal: 18,
              vertical: 12,
            ),
            border: OutlineInputBorder(
              borderRadius: BorderRadius.circular(999),
              borderSide: const BorderSide(color: AppColors.line),
            ),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(999),
              borderSide: const BorderSide(color: AppColors.line),
            ),
          ),
          onChanged: (val) async {
            setState(() {});
            if (val.trim().length >= 2) {
              final remote = await state.searchSkills(val.trim());
              if (mounted && remote.isNotEmpty) {
                setState(() {
                  _academics = {..._academics, ...remote}.toList();
                });
              }
            }
          },
        ),
        const SizedBox(height: 13),
        SectionHeader(
          title: 'Selected (${state.selectedSubjects.length})',
          actionLabel: 'Clear',
          actionColor: AppColors.green,
          onAction: () {
            state.clearSubjects();
            showAppToast(context, 'Cleared');
          },
        ),
        const SizedBox(height: 8),
        Wrap(
          spacing: 8,
          runSpacing: 8,
          children: state.selectedSubjects
              .map(
                (s) => PillChip(
                  label: '$s ✕',
                  selected: true,
                  accent: accent,
                  onTap: () => state.toggleSubject(s),
                ),
              )
              .toList(),
        ),
        const SizedBox(height: 13),
        AppCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              SectionHeader(title: 'Subjects · ${filtered.length}'),
              const SizedBox(height: 10),
              Wrap(
                spacing: 8,
                runSpacing: 8,
                children: filtered
                    .map(
                      (s) => PillChip(
                        label: s,
                        selected: state.selectedSubjects.contains(s),
                        accent: accent,
                        onTap: () => state.toggleSubject(s),
                      ),
                    )
                    .toList(),
              ),
            ],
          ),
        ),
        const SizedBox(height: 13),
        AppCard(
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              const SectionHeader(title: 'Classes & boards'),
              const SizedBox(height: 10),
              Wrap(
                spacing: 8,
                runSpacing: 8,
                children: _classes
                    .map(
                      (c) => PillChip(
                        label: c,
                        selected: state.selectedClasses.contains(c),
                        accent: accent,
                        onTap: () => state.toggleClassLevel(c),
                      ),
                    )
                    .toList(),
              ),
              const SizedBox(height: 8),
              Wrap(
                spacing: 8,
                runSpacing: 8,
                children: _boards
                    .map(
                      (b) => PillChip(
                        label: b,
                        selected: state.selectedBoards.contains(b),
                        accent: accent,
                        onTap: () => state.toggleBoard(b),
                      ),
                    )
                    .toList(),
              ),
            ],
          ),
        ),
        const SizedBox(height: 16),
        AppButton(
          label: 'Save & back to checklist',
          accentColor: AppColors.green,
          onPressed: () async {
            if (state.selectedSubjects.isEmpty) {
              showAppToast(context, 'Select at least 1 subject');
              return;
            }
            if (state.selectedClasses.isEmpty) {
              showAppToast(context, 'Select at least 1 class');
              return;
            }
            if (state.selectedBoards.isEmpty) {
              showAppToast(context, 'Select at least 1 board');
              return;
            }
            try {
              await state.saveTutorSubjects();
              if (!context.mounted) return;
              widget.onBack();
              showAppToast(context, 'Saved ✓');
            } catch (e) {
              if (context.mounted) showAppToast(context, e.toString());
            }
          },
        ),
      ],
    );
  }
}
