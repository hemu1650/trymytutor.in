import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../core/utils/validators.dart';
import '../../models/models.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

Future<void> showBookDemoSheet(
  BuildContext context,
  AppState state,
  TutorModel tutor, {
  VoidCallback? onBooked,
}) async {
  var selectedDateIdx = 0;
  var selectedSlotIdx = 1; // 5:00 pm
  final noteController = TextEditingController();
  final formKey = GlobalKey<FormState>();

  const weekdays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
  final now = DateTime.now();
  final dateObjects = List.generate(5, (i) => now.add(Duration(days: i + 1)));
  final dates = List.generate(5, (i) {
    final d = dateObjects[i];
    final label = i == 0 ? 'Tomorrow' : weekdays[d.weekday - 1];
    return (label, d.day.toString());
  });
  final slots = ['4:00 pm', '5:00 pm', '6:00 pm'];
  final accent = RoleAccent.forRole(UserRole.parent);

  await showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    backgroundColor: AppColors.bg,
    shape: const RoundedRectangleBorder(
      borderRadius: BorderRadius.vertical(top: Radius.circular(26)),
    ),
    builder: (ctx) {
      return StatefulBuilder(
        builder: (ctx, setModalState) {
          final slotLabel =
              '${slots[selectedSlotIdx]} ${dates[selectedDateIdx].$1.toLowerCase()}';
          return Padding(
            padding: EdgeInsets.fromLTRB(
              18,
              10,
              18,
              MediaQuery.of(ctx).viewInsets.bottom + 24,
            ),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Center(
                  child: Container(
                    width: 44,
                    height: 5,
                    decoration: BoxDecoration(
                      color: const Color(0xFFCFD8E0),
                      borderRadius: BorderRadius.circular(5),
                    ),
                  ),
                ),
                const SizedBox(height: 12),
                Text(
                  'Book your free demo · ${tutor.name.split(' ').first} ${tutor.name.split(' ').last[0]}.',
                  style: AppTheme.headingStyle(fontSize: 17),
                ),
                const SizedBox(height: 13),
                SizedBox(
                  height: 62,
                  child: ListView.separated(
                    scrollDirection: Axis.horizontal,
                    itemCount: dates.length,
                    separatorBuilder: (_, _) => const SizedBox(width: 8),
                    itemBuilder: (_, i) {
                      final active = i == selectedDateIdx;
                      return InkWell(
                        onTap: () => setModalState(() => selectedDateIdx = i),
                        borderRadius: BorderRadius.circular(14),
                        child: Container(
                          width: 64,
                          decoration: BoxDecoration(
                            color: active ? accent.tint : AppColors.card,
                            borderRadius: BorderRadius.circular(14),
                            border: Border.all(
                              color: active ? accent.primary : AppColors.line,
                              width: 1.5,
                            ),
                          ),
                          child: Column(
                            mainAxisAlignment: MainAxisAlignment.center,
                            children: [
                              Text(
                                dates[i].$1,
                                style: TextStyle(
                                  fontSize: 10,
                                  color: active ? accent.dark : AppColors.muted,
                                ),
                              ),
                              Text(
                                dates[i].$2,
                                style: AppTheme.headingStyle(
                                  fontSize: 16,
                                  color: active ? accent.dark : AppColors.ink,
                                ),
                              ),
                            ],
                          ),
                        ),
                      );
                    },
                  ),
                ),
                const SizedBox(height: 13),
                Row(
                  children: List.generate(slots.length, (i) {
                    final disabled = i == 0;
                    final active = i == selectedSlotIdx;
                    return Expanded(
                      child: Padding(
                        padding: EdgeInsets.only(right: i < 2 ? 8 : 0),
                        child: InkWell(
                          onTap: disabled
                              ? null
                              : () => setModalState(() => selectedSlotIdx = i),
                          borderRadius: BorderRadius.circular(11),
                          child: Opacity(
                            opacity: disabled ? 0.35 : 1.0,
                            child: Container(
                              padding: const EdgeInsets.symmetric(vertical: 11),
                              decoration: BoxDecoration(
                                color: active ? accent.tint : AppColors.card,
                                borderRadius: BorderRadius.circular(11),
                                border: Border.all(
                                  color:
                                      active ? accent.primary : AppColors.line,
                                  width: 1.5,
                                ),
                              ),
                              alignment: Alignment.center,
                              child: Text(
                                slots[i],
                                style: TextStyle(
                                  fontSize: 13,
                                  decoration: disabled
                                      ? TextDecoration.lineThrough
                                      : null,
                                  fontWeight: active
                                      ? FontWeight.w700
                                      : FontWeight.w400,
                                  color: active ? accent.dark : AppColors.text,
                                ),
                              ),
                            ),
                          ),
                        ),
                      ),
                    );
                  }),
                ),
                const SizedBox(height: 13),
                Text(
                  'Anything he should know? (optional)',
                  style: AppTheme.headingStyle(fontSize: 12.5),
                ),
                const SizedBox(height: 7),
                Form(
                  key: formKey,
                  child: TextFormField(
                    controller: noteController,
                    maxLength: 250,
                    decoration: const InputDecoration(
                      hintText: 'Weak in trigonometry, boards in March',
                      counterText: '',
                    ),
                    validator: (v) {
                      if (v != null && v.trim().length > 250) {
                        return 'Keep note under 250 characters';
                      }
                      return null;
                    },
                  ),
                ),
                const SizedBox(height: 10),
                const Text(
                  'Free demo · you can hold 5 demo requests · cancel anytime before he accepts.',
                  style: TextStyle(fontSize: 12, color: AppColors.muted),
                ),
                const SizedBox(height: 13),
                AppButton(
                  label: 'Confirm $slotLabel',
                  onPressed: () async {
                    if (!(formKey.currentState?.validate() ?? true)) return;
                    final d = dateObjects[selectedDateIdx];
                    final isoDate =
                        '${d.year.toString().padLeft(4, '0')}-${d.month.toString().padLeft(2, '0')}-${d.day.toString().padLeft(2, '0')}';
                    Navigator.of(ctx).pop();

                    if (!state.isSignedIn && context.mounted) {
                      await showAuthSheet(
                        context,
                        state,
                        onVerified: () async {
                          try {
                            await state.bookDemo(
                              tutor: tutor,
                              date: isoDate,
                              slot: slots[selectedSlotIdx],
                              remarks: noteController.text.trim(),
                            );
                            onBooked?.call();
                            if (context.mounted) {
                              showAppToast(
                                context,
                                'Demo requested — ${tutor.name.split(' ').first} notified ✓',
                              );
                            }
                          } catch (e) {
                            if (context.mounted) {
                              showAppToast(context, e.toString());
                            }
                          }
                        },
                      );
                    } else if (context.mounted) {
                      try {
                        await state.bookDemo(
                          tutor: tutor,
                          date: isoDate,
                          slot: slots[selectedSlotIdx],
                          remarks: noteController.text.trim(),
                        );
                        onBooked?.call();
                        if (context.mounted) {
                          showAppToast(
                            context,
                            'Demo requested — ${tutor.name.split(' ').first} notified ✓',
                          );
                        }
                      } catch (e) {
                        if (context.mounted) {
                          showAppToast(context, e.toString());
                        }
                      }
                    }
                  },
                ),
              ],
            ),
          );
        },
      );
    },
  );
}

Future<bool> showAuthSheet(
  BuildContext context,
  AppState state, {
  Future<void> Function()? onVerifiedSync,
  VoidCallback? onVerified,
}) async {
  final phoneController = TextEditingController(
    text: state.userPhone.isNotEmpty ? state.userPhone : '',
  );
  final otpController = TextEditingController();
  final nameController = TextEditingController();
  final formKey = GlobalKey<FormState>();
  var submitting = false;
  String? errorText;
  String? infoText;

  final result = await showModalBottomSheet<bool>(
    context: context,
    isScrollControlled: true,
    backgroundColor: AppColors.bg,
    shape: const RoundedRectangleBorder(
      borderRadius: BorderRadius.vertical(top: Radius.circular(26)),
    ),
    builder: (ctx) {
      return StatefulBuilder(
        builder: (ctx, setModalState) {
          return Padding(
            padding: EdgeInsets.fromLTRB(
              18,
              10,
              18,
              MediaQuery.of(ctx).viewInsets.bottom + 24,
            ),
            child: SingleChildScrollView(
              child: Form(
                key: formKey,
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    Center(
                      child: Container(
                        width: 44,
                        height: 5,
                        decoration: BoxDecoration(
                          color: const Color(0xFFCFD8E0),
                          borderRadius: BorderRadius.circular(5),
                        ),
                      ),
                    ),
                    const SizedBox(height: 12),
                    Text(
                      'Sign in with OTP',
                      style: AppTheme.headingStyle(fontSize: 17),
                    ),
                    const SizedBox(height: 6),
                    const Text(
                      'Enter your 10-digit mobile number to receive a 6-digit OTP.',
                      style: TextStyle(fontSize: 12.5, color: AppColors.muted),
                    ),
                    const SizedBox(height: 13),
                    Text(
                      'Mobile number',
                      style: AppTheme.headingStyle(fontSize: 12.5),
                    ),
                    const SizedBox(height: 7),
                    Row(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Expanded(
                          child: TextFormField(
                            controller: phoneController,
                            keyboardType: TextInputType.phone,
                            decoration: const InputDecoration(
                              hintText: '10-digit mobile (e.g. 9811223344)',
                            ),
                            validator: Validators.validatePhone,
                          ),
                        ),
                        const SizedBox(width: 8),
                        AppButton(
                          label: submitting ? '...' : 'Send OTP',
                          small: true,
                          variant: AppButtonVariant.soft,
                          onPressed: () async {
                            if (submitting) return;
                            final phoneErr = Validators.validatePhone(
                              phoneController.text,
                            );
                            if (phoneErr != null) {
                              setModalState(() => errorText = phoneErr);
                              return;
                            }
                            setModalState(() {
                              submitting = true;
                              errorText = null;
                              infoText = null;
                            });
                            try {
                              final msg = await state.sendOtp(
                                phone: phoneController.text,
                                role: 'parent',
                              );
                              if (ctx.mounted) {
                                setModalState(() => infoText = msg);
                              }
                            } catch (e) {
                              if (ctx.mounted) {
                                setModalState(() => errorText = e.toString());
                              }
                            } finally {
                              if (ctx.mounted) {
                                setModalState(() => submitting = false);
                              }
                            }
                          },
                        ),
                      ],
                    ),
                    const SizedBox(height: 13),
                    Text(
                      '6-digit OTP',
                      style: AppTheme.headingStyle(fontSize: 12.5),
                    ),
                    const SizedBox(height: 7),
                    TextFormField(
                      controller: otpController,
                      keyboardType: TextInputType.number,
                      maxLength: 6,
                      decoration: const InputDecoration(
                        hintText: 'Enter 6-digit OTP',
                        counterText: '',
                      ),
                      validator: Validators.validateOtp,
                    ),
                    const SizedBox(height: 13),
                    Text(
                      'Your name (new users)',
                      style: AppTheme.headingStyle(fontSize: 12.5),
                    ),
                    const SizedBox(height: 7),
                    TextFormField(
                      controller: nameController,
                      decoration: const InputDecoration(
                        hintText: 'e.g. Nandani Kumari',
                      ),
                      validator: (v) =>
                          Validators.validateName(v, required: false),
                    ),
                    if (infoText != null) ...[
                      const SizedBox(height: 10),
                      Text(
                        infoText!,
                        style: const TextStyle(
                          fontSize: 12.5,
                          color: AppColors.ok,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
                    ],
                    if (errorText != null) ...[
                      const SizedBox(height: 10),
                      Text(
                        errorText!,
                        style: const TextStyle(
                          fontSize: 12.5,
                          color: AppColors.bad,
                          fontWeight: FontWeight.w600,
                        ),
                      ),
                    ],
                    const SizedBox(height: 10),
                    const Text(
                      'By continuing you accept our Terms & Privacy policy.',
                      style: TextStyle(fontSize: 12, color: AppColors.muted),
                    ),
                    const SizedBox(height: 13),
                    AppButton(
                      label:
                          submitting ? 'Verifying…' : 'Verify OTP & Continue',
                      onPressed: () async {
                        if (submitting) return;
                        if (!(formKey.currentState?.validate() ?? false)) {
                          return;
                        }
                        setModalState(() {
                          submitting = true;
                          errorText = null;
                        });
                        try {
                          final msg = await state.loginWithOtp(
                            phone: phoneController.text,
                            otp: otpController.text.trim(),
                            role: 'parent',
                            name: nameController.text,
                          );
                          if (!ctx.mounted) return;
                          Navigator.of(ctx).pop(true);
                          if (onVerifiedSync != null) {
                            await onVerifiedSync();
                          }
                          onVerified?.call();
                          if (context.mounted) showAppToast(context, msg);
                        } catch (e) {
                          if (ctx.mounted) {
                            setModalState(() {
                              errorText = e.toString();
                              submitting = false;
                            });
                          }
                        }
                      },
                    ),
                  ],
                ),
              ),
            ),
          );
        },
      );
    },
  );
  return result == true;
}

Future<void> showRateSessionSheet(
  BuildContext context,
  AppState state, {
  int? bookingId,
}) async {
  var stars = 4;
  final selectedTags = <String>{'Explains well'};
  final tags = ['On time', 'Explains well', 'Patient', 'Homework given'];
  final accent = RoleAccent.forRole(UserRole.parent);

  await showModalBottomSheet<void>(
    context: context,
    backgroundColor: AppColors.bg,
    shape: const RoundedRectangleBorder(
      borderRadius: BorderRadius.vertical(top: Radius.circular(26)),
    ),
    builder: (ctx) {
      return StatefulBuilder(
        builder: (ctx, setModalState) {
          return Padding(
            padding: const EdgeInsets.fromLTRB(18, 10, 18, 24),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Center(
                  child: Container(
                    width: 44,
                    height: 5,
                    decoration: BoxDecoration(
                      color: const Color(0xFFCFD8E0),
                      borderRadius: BorderRadius.circular(5),
                    ),
                  ),
                ),
                const SizedBox(height: 14),
                Text(
                  'How was today’s class?',
                  textAlign: TextAlign.center,
                  style: AppTheme.headingStyle(fontSize: 18),
                ),
                const SizedBox(height: 14),
                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: List.generate(5, (i) {
                    final filled = i < stars;
                    return IconButton(
                      onPressed: () => setModalState(() => stars = i + 1),
                      icon: Icon(
                        Icons.star_rounded,
                        size: 36,
                        color:
                            filled ? AppColors.warn : const Color(0xFFD5DCE3),
                      ),
                    );
                  }),
                ),
                const SizedBox(height: 10),
                Wrap(
                  alignment: WrapAlignment.center,
                  spacing: 8,
                  runSpacing: 8,
                  children: tags.map((tag) {
                    final active = selectedTags.contains(tag);
                    return PillChip(
                      label: tag,
                      selected: active,
                      accent: accent,
                      onTap: () => setModalState(() {
                        if (active) {
                          selectedTags.remove(tag);
                        } else {
                          selectedTags.add(tag);
                        }
                      }),
                    );
                  }).toList(),
                ),
                const SizedBox(height: 16),
                AppButton(
                  label: 'Mark present & save',
                  onPressed: () async {
                    try {
                      await state.markSessionPresent(
                        stars,
                        bookingId: bookingId,
                        tags: selectedTags.toList(),
                        attendance: 'present',
                      );
                      if (!ctx.mounted) return;
                      Navigator.of(ctx).pop();
                      if (context.mounted) {
                        showAppToast(context, 'Attendance + rating saved ✓');
                      }
                    } catch (e) {
                      if (context.mounted) showAppToast(context, e.toString());
                    }
                  },
                ),
                const SizedBox(height: 10),
                TextButton(
                  onPressed: () async {
                    try {
                      await state.markSessionPresent(
                        stars,
                        bookingId: bookingId,
                        tags: selectedTags.toList(),
                        attendance: 'absent',
                      );
                      if (!ctx.mounted) return;
                      Navigator.of(ctx).pop();
                      if (context.mounted) {
                        showAppToast(context, 'Marked absent — recorded');
                      }
                    } catch (e) {
                      if (context.mounted) showAppToast(context, e.toString());
                    }
                  },
                  child: const Text(
                    'Tutor didn’t come',
                    style: TextStyle(color: AppColors.muted, fontSize: 13),
                  ),
                ),
              ],
            ),
          );
        },
      );
    },
  );
}

Future<void> showLocationPickerSheet(
  BuildContext context,
  AppState state,
) async {
  final searchCtrl = TextEditingController();
  var results = <String>[
    'Lajpat Nagar, Delhi',
    'Kalkaji, Delhi',
    'South Extension, Delhi',
    'Greater Kailash, Delhi',
    'Saket, Delhi',
  ];
  var searching = false;

  await showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    backgroundColor: AppColors.bg,
    shape: const RoundedRectangleBorder(
      borderRadius: BorderRadius.vertical(top: Radius.circular(26)),
    ),
    builder: (ctx) {
      return StatefulBuilder(
        builder: (ctx, setModalState) {
          return Padding(
            padding: EdgeInsets.fromLTRB(
              18,
              10,
              18,
              MediaQuery.of(ctx).viewInsets.bottom + 24,
            ),
            child: Column(
              mainAxisSize: MainAxisSize.min,
              crossAxisAlignment: CrossAxisAlignment.stretch,
              children: [
                Center(
                  child: Container(
                    width: 44,
                    height: 5,
                    decoration: BoxDecoration(
                      color: const Color(0xFFCFD8E0),
                      borderRadius: BorderRadius.circular(5),
                    ),
                  ),
                ),
                const SizedBox(height: 12),
                Text(
                  'Choose your locality',
                  style: AppTheme.headingStyle(fontSize: 17),
                ),
                const SizedBox(height: 10),
                TextField(
                  controller: searchCtrl,
                  decoration: const InputDecoration(
                    hintText: 'Search locality or pincode (e.g. Lajpat)…',
                    prefixIcon: Icon(Icons.search),
                  ),
                  onChanged: (val) async {
                    if (val.trim().length < 2) return;
                    setModalState(() => searching = true);
                    final apiLocs = await state.searchLocations(val.trim());
                    if (ctx.mounted) {
                      setModalState(() {
                        searching = false;
                        if (apiLocs.isNotEmpty) results = apiLocs;
                      });
                    }
                  },
                ),
                const SizedBox(height: 10),
                if (searching)
                  const Padding(
                    padding: EdgeInsets.symmetric(vertical: 12),
                    child: Center(child: CircularProgressIndicator()),
                  )
                else
                  ConstrainedBox(
                    constraints: const BoxConstraints(maxHeight: 240),
                    child: ListView.separated(
                      shrinkWrap: true,
                      itemCount: results.length,
                      separatorBuilder: (_, _) => const Divider(height: 1),
                      itemBuilder: (_, i) {
                        final loc = results[i];
                        return ListTile(
                          dense: true,
                          leading: const Icon(
                            Icons.location_on_outlined,
                            color: AppColors.saffron,
                          ),
                          title: Text(loc),
                          onTap: () {
                            state.setLocation(loc);
                            Navigator.of(ctx).pop();
                            showAppToast(context, 'Location set to $loc');
                          },
                        );
                      },
                    ),
                  ),
              ],
            ),
          );
        },
      );
    },
  );
}

Future<void> showEditParentProfileSheet(
  BuildContext context,
  AppState state,
) async {
  final nameCtrl = TextEditingController(text: state.userName);
  final locCtrl = TextEditingController(text: state.location);
  final formKey = GlobalKey<FormState>();
  var classPref = state.classPref;
  var boardPref = state.boardPref;
  var budgetPref = state.reqBudget;
  var saving = false;
  final accent = RoleAccent.forRole(UserRole.parent);

  const classes = ['Class 6', 'Class 8', 'Class 10', 'Class 12'];
  const boards = ['CBSE', 'ICSE', 'IB', 'State'];
  const budgets = ['₹250–350', '₹350–500', '₹500–800'];

  await showModalBottomSheet<void>(
    context: context,
    isScrollControlled: true,
    backgroundColor: AppColors.bg,
    shape: const RoundedRectangleBorder(
      borderRadius: BorderRadius.vertical(top: Radius.circular(26)),
    ),
    builder: (ctx) {
      return StatefulBuilder(
        builder: (ctx, setModalState) {
          return Padding(
            padding: EdgeInsets.fromLTRB(
              18,
              10,
              18,
              MediaQuery.of(ctx).viewInsets.bottom + 24,
            ),
            child: SingleChildScrollView(
              child: Form(
                key: formKey,
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    Center(
                      child: Container(
                        width: 44,
                        height: 5,
                        decoration: BoxDecoration(
                          color: const Color(0xFFCFD8E0),
                          borderRadius: BorderRadius.circular(5),
                        ),
                      ),
                    ),
                    const SizedBox(height: 12),
                    Text(
                      'Edit student & parent profile',
                      style: AppTheme.headingStyle(fontSize: 17),
                    ),
                    const SizedBox(height: 12),
                    Text('Name', style: AppTheme.headingStyle(fontSize: 12.5)),
                    const SizedBox(height: 6),
                    TextFormField(
                      controller: nameCtrl,
                      validator: (v) => Validators.validateName(v),
                    ),
                    const SizedBox(height: 12),
                    Text(
                      'Location',
                      style: AppTheme.headingStyle(fontSize: 12.5),
                    ),
                    const SizedBox(height: 6),
                    TextFormField(
                      controller: locCtrl,
                      validator: (v) => Validators.validateRequiredText(
                        v,
                        fieldName: 'Location',
                      ),
                    ),
                  const SizedBox(height: 12),
                  Text('Class', style: AppTheme.headingStyle(fontSize: 12.5)),
                  const SizedBox(height: 6),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: classes
                        .map(
                          (c) => PillChip(
                            label: c,
                            selected: classPref == c,
                            accent: accent,
                            onTap: () => setModalState(() => classPref = c),
                          ),
                        )
                        .toList(),
                  ),
                  const SizedBox(height: 12),
                  Text('Board', style: AppTheme.headingStyle(fontSize: 12.5)),
                  const SizedBox(height: 6),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: boards
                        .map(
                          (b) => PillChip(
                            label: b,
                            selected: boardPref == b,
                            accent: accent,
                            onTap: () => setModalState(() => boardPref = b),
                          ),
                        )
                        .toList(),
                  ),
                  const SizedBox(height: 12),
                  Text(
                    'Hourly Budget',
                    style: AppTheme.headingStyle(fontSize: 12.5),
                  ),
                  const SizedBox(height: 6),
                  Wrap(
                    spacing: 8,
                    runSpacing: 8,
                    children: budgets
                        .map(
                          (b) => PillChip(
                            label: b,
                            selected: budgetPref == b,
                            accent: accent,
                            onTap: () => setModalState(() => budgetPref = b),
                          ),
                        )
                        .toList(),
                  ),
                  const SizedBox(height: 16),
                  AppButton(
                    label: saving ? 'Saving…' : 'Save profile',
                    onPressed: () async {
                      if (saving) return;
                      if (!(formKey.currentState?.validate() ?? false)) return;
                      setModalState(() => saving = true);
                      try {
                        await state.updateParentProfile(
                          name: nameCtrl.text.trim(),
                          location: locCtrl.text.trim(),
                          classPref: classPref,
                          boardPref: boardPref,
                          budgetPref: budgetPref,
                        );
                        if (!ctx.mounted) return;
                        Navigator.of(ctx).pop();
                        if (context.mounted) {
                          showAppToast(context, 'Profile updated ✓');
                        }
                      } catch (e) {
                        if (ctx.mounted) setModalState(() => saving = false);
                        if (context.mounted) showAppToast(context, e.toString());
                      }
                    },
                  ),
                ],
                ),
              ),
            ),
          );
        },
      );
    },
  );
}
