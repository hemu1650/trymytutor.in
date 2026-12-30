import 'dart:math' as math;
import 'package:material_ui/material_ui.dart';
import '../core/theme/app_theme.dart';
import '../models/models.dart';

void showAppToast(BuildContext context, String message) {
  ScaffoldMessenger.of(context)
    ..hideCurrentSnackBar()
    ..showSnackBar(
      SnackBar(
        content: Text(
          message,
          textAlign: TextAlign.center,
          style: const TextStyle(color: Colors.white, fontSize: 13),
        ),
        behavior: SnackBarBehavior.floating,
        backgroundColor: AppColors.ink,
        shape: const StadiumBorder(),
        margin: const EdgeInsets.symmetric(horizontal: 28, vertical: 16),
        duration: const Duration(milliseconds: 2200),
      ),
    );
}

class BrandLogo extends StatelessWidget {
  final bool lightText;
  final double fontSize;
  final String? suffix;

  const BrandLogo({
    super.key,
    this.lightText = false,
    this.fontSize = 24,
    this.suffix,
  });

  @override
  Widget build(BuildContext context) {
    final textColor = lightText ? Colors.white : AppColors.ink;
    final subColor =
        lightText ? Colors.white.withValues(alpha: 0.8) : AppColors.mutedLight;

    return Row(
      mainAxisSize: MainAxisSize.min,
      crossAxisAlignment: CrossAxisAlignment.baseline,
      textBaseline: TextBaseline.alphabetic,
      children: [
        Column(
          crossAxisAlignment: CrossAxisAlignment.center,
          mainAxisSize: MainAxisSize.min,
          children: [
            RichText(
              text: TextSpan(
                style: AppTheme.headingStyle(
                  fontSize: fontSize,
                  fontWeight: FontWeight.w800,
                  color: textColor,
                  height: 1.0,
                ),
                children: const [
                  TextSpan(text: 'Try'),
                  TextSpan(
                    text: 'My',
                    style: TextStyle(color: AppColors.saffron),
                  ),
                  TextSpan(text: 'Tutor'),
                ],
              ),
            ),
            const SizedBox(height: 3),
            Text(
              'Any Class. Any Subject. Anywhere.',
              style: TextStyle(
                fontSize: 9,
                color: subColor,
                letterSpacing: 0.1,
              ),
            ),
          ],
        ),
        if (suffix != null) ...[
          const SizedBox(width: 8),
          Text(
            suffix!,
            style: TextStyle(
              fontSize: 14,
              color: lightText
                  ? Colors.white.withValues(alpha: 0.85)
                  : AppColors.muted,
            ),
          ),
        ],
      ],
    );
  }
}

/// Hero header with overlapping rounded white sheet (`hero2` + `sheet2`).
class HeroSheetScaffold extends StatelessWidget {
  final Widget heroContent;
  final List<Widget> sheetChildren;
  final bool accentHero;
  final Color? accentColor;
  final Widget? bottomNavigationBar;
  final Widget? stickyFooter;
  final EdgeInsets sheetPadding;

  const HeroSheetScaffold({
    super.key,
    required this.heroContent,
    required this.sheetChildren,
    this.accentHero = false,
    this.accentColor,
    this.bottomNavigationBar,
    this.stickyFooter,
    this.sheetPadding = const EdgeInsets.fromLTRB(18, 18, 18, 24),
  });

  @override
  Widget build(BuildContext context) {
    final bgHero = accentHero
        ? (accentColor ?? Theme.of(context).colorScheme.primary)
        : AppColors.backdrop;

    return Scaffold(
      backgroundColor: AppColors.bg,
      bottomNavigationBar: bottomNavigationBar,
      body: Column(
        children: [
          Expanded(
            child: CustomScrollView(
              slivers: [
                SliverToBoxAdapter(
                  child: Container(
                    decoration: BoxDecoration(
                      color: bgHero,
                      border: accentHero
                          ? null
                          : const Border(
                              bottom: BorderSide(color: AppColors.line),
                            ),
                    ),
                    padding: EdgeInsets.fromLTRB(
                      20,
                      MediaQuery.of(context).padding.top + 16,
                      20,
                      44,
                    ),
                    child: heroContent,
                  ),
                ),
                SliverToBoxAdapter(
                  child: Transform.translate(
                    offset: const Offset(0, -24),
                    child: Container(
                      decoration: const BoxDecoration(
                        color: AppColors.bg,
                        borderRadius: BorderRadius.vertical(
                          top: Radius.circular(26),
                        ),
                      ),
                      padding: sheetPadding,
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.stretch,
                        children: sheetChildren,
                      ),
                    ),
                  ),
                ),
              ],
            ),
          ),
          ?stickyFooter,
        ],
      ),
    );
  }
}

class BackPillButton extends StatelessWidget {
  final VoidCallback onTap;
  final bool onAccent;

  const BackPillButton({
    super.key,
    required this.onTap,
    this.onAccent = false,
  });

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(20),
      child: Container(
        width: 36,
        height: 36,
        decoration: BoxDecoration(
          shape: BoxShape.circle,
          color: onAccent
              ? Colors.white.withValues(alpha: 0.16)
              : Colors.black.withValues(alpha: 0.06),
          border: onAccent ? null : Border.all(color: AppColors.line),
        ),
        alignment: Alignment.center,
        child: Icon(
          Icons.chevron_left,
          size: 22,
          color: onAccent ? Colors.white : AppColors.ink,
        ),
      ),
    );
  }
}

class LocPillButton extends StatelessWidget {
  final String label;
  final VoidCallback? onTap;
  final bool onAccent;

  const LocPillButton({
    super.key,
    required this.label,
    this.onTap,
    this.onAccent = false,
  });

  @override
  Widget build(BuildContext context) {
    final pill = Container(
      padding: const EdgeInsets.symmetric(horizontal: 13, vertical: 6),
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(999),
        color: onAccent
            ? Colors.white.withValues(alpha: 0.16)
            : Colors.black.withValues(alpha: 0.05),
        border: onAccent ? null : Border.all(color: AppColors.line),
      ),
      child: Text(
        label,
        style: TextStyle(
          fontSize: 12,
          color: onAccent ? Colors.white : AppColors.ink,
          fontWeight: FontWeight.w500,
        ),
      ),
    );
    if (onTap == null) return pill;
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(999),
      child: pill,
    );
  }
}

class AppCard extends StatelessWidget {
  final Widget child;
  final EdgeInsets padding;
  final Color? color;
  final Color? borderColor;
  final VoidCallback? onTap;

  const AppCard({
    super.key,
    required this.child,
    this.padding = const EdgeInsets.all(16),
    this.color,
    this.borderColor,
    this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final card = Container(
      padding: padding,
      decoration: BoxDecoration(
        color: color ?? AppColors.card,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: borderColor ?? AppColors.line),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF1B2A4A).withValues(alpha: 0.06),
            blurRadius: 10,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: child,
    );

    if (onTap == null) return card;
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(14),
      child: card,
    );
  }
}

enum AppButtonVariant { primary, ghost, soft }

class AppButton extends StatelessWidget {
  final String label;
  final VoidCallback onPressed;
  final AppButtonVariant variant;
  final bool small;
  final Color? accentColor;
  final Color? accentTint;
  final Color? accentDark;

  const AppButton({
    super.key,
    required this.label,
    required this.onPressed,
    this.variant = AppButtonVariant.primary,
    this.small = false,
    this.accentColor,
    this.accentTint,
    this.accentDark,
  });

  @override
  Widget build(BuildContext context) {
    final primary = accentColor ?? Theme.of(context).colorScheme.primary;
    final tint = accentTint ?? AppColors.saffronTint;
    final dark = accentDark ?? AppColors.saffronDark;

    Color bg;
    Color fg;
    BorderSide? side;

    switch (variant) {
      case AppButtonVariant.primary:
        bg = primary;
        fg = Colors.white;
        break;
      case AppButtonVariant.ghost:
        bg = AppColors.card;
        fg = primary;
        side = BorderSide(color: primary, width: 1.5);
        break;
      case AppButtonVariant.soft:
        bg = tint;
        fg = dark;
        break;
    }

    return SizedBox(
      width: small ? null : double.infinity,
      child: ElevatedButton(
        onPressed: onPressed,
        style: ElevatedButton.styleFrom(
          backgroundColor: bg,
          foregroundColor: fg,
          elevation: 0,
          padding: EdgeInsets.symmetric(
            horizontal: small ? 16 : 20,
            vertical: small ? 10 : 15,
          ),
          shape: RoundedRectangleBorder(
            borderRadius: BorderRadius.circular(small ? 11 : 12),
            side: side ?? BorderSide.none,
          ),
          textStyle: AppTheme.headingStyle(
            fontSize: small ? 13 : 15,
            fontWeight: FontWeight.w600,
            color: fg,
          ),
        ),
        child: Text(label),
      ),
    );
  }
}

class TagBadge extends StatelessWidget {
  final String label;
  final TutorTagTone tone;
  final RoleAccent accent;

  const TagBadge({
    super.key,
    required this.label,
    required this.tone,
    required this.accent,
  });

  @override
  Widget build(BuildContext context) {
    Color bg;
    Color fg;
    switch (tone) {
      case TutorTagTone.accent:
        bg = accent.tint;
        fg = accent.dark;
        break;
      case TutorTagTone.green:
        bg = AppColors.greenTint;
        fg = AppColors.greenDark;
        break;
      case TutorTagTone.orange:
        bg = AppColors.warnBg;
        fg = AppColors.warnText;
        break;
      case TutorTagTone.slate:
        bg = AppColors.slateTint;
        fg = AppColors.slate;
        break;
      case TutorTagTone.red:
        bg = AppColors.badBg;
        fg = AppColors.bad;
        break;
    }
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
      decoration: BoxDecoration(
        color: bg,
        borderRadius: BorderRadius.circular(999),
      ),
      child: Text(
        label,
        style: TextStyle(
          fontSize: 11,
          fontWeight: FontWeight.w700,
          color: fg,
        ),
      ),
    );
  }
}

class PillChip extends StatelessWidget {
  final String label;
  final bool selected;
  final VoidCallback onTap;
  final RoleAccent accent;

  const PillChip({
    super.key,
    required this.label,
    required this.selected,
    required this.onTap,
    required this.accent,
  });

  @override
  Widget build(BuildContext context) {
    return InkWell(
      onTap: onTap,
      borderRadius: BorderRadius.circular(999),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 9),
        decoration: BoxDecoration(
          color: selected ? accent.tint : AppColors.card,
          borderRadius: BorderRadius.circular(999),
          border: Border.all(
            color: selected ? accent.primary : AppColors.line,
          ),
        ),
        child: Text(
          label,
          style: TextStyle(
            fontSize: 13,
            color: selected ? accent.dark : AppColors.text,
            fontWeight: selected ? FontWeight.w600 : FontWeight.w400,
          ),
        ),
      ),
    );
  }
}

class SectionHeader extends StatelessWidget {
  final String title;
  final String? actionLabel;
  final VoidCallback? onAction;
  final Color? actionColor;

  const SectionHeader({
    super.key,
    required this.title,
    this.actionLabel,
    this.onAction,
    this.actionColor,
  });

  @override
  Widget build(BuildContext context) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          title.toUpperCase(),
          style: const TextStyle(
            fontSize: 11.5,
            fontWeight: FontWeight.w700,
            letterSpacing: 1.0,
            color: AppColors.muted,
          ),
        ),
        if (actionLabel != null && onAction != null)
          GestureDetector(
            onTap: onAction,
            child: Text(
              actionLabel!,
              style: TextStyle(
                fontSize: 12.5,
                fontWeight: FontWeight.w500,
                color: actionColor ?? Theme.of(context).colorScheme.primary,
              ),
            ),
          ),
      ],
    );
  }
}

class StatBox extends StatelessWidget {
  final String value;
  final String label;

  const StatBox({super.key, required this.value, required this.label});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: AppColors.card,
        border: Border.all(color: AppColors.line),
        borderRadius: BorderRadius.circular(11),
      ),
      child: Column(
        children: [
          Text(
            value,
            style: AppTheme.headingStyle(
              fontSize: 19,
              fontWeight: FontWeight.w900,
            ),
          ),
          const SizedBox(height: 2),
          Text(
            label,
            textAlign: TextAlign.center,
            style: const TextStyle(fontSize: 11, color: AppColors.muted),
          ),
        ],
      ),
    );
  }
}

class KeyValueRow extends StatelessWidget {
  final String label;
  final String value;
  final VoidCallback? onTap;

  const KeyValueRow({
    super.key,
    required this.label,
    required this.value,
    this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final row = Padding(
      padding: const EdgeInsets.symmetric(vertical: 8),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          Expanded(
            child: Text(
              label,
              style: const TextStyle(fontSize: 13.5, color: AppColors.text),
            ),
          ),
          const SizedBox(width: 8),
          Text(
            value,
            textAlign: TextAlign.right,
            style: AppTheme.headingStyle(
              fontSize: 13.5,
              fontWeight: FontWeight.w700,
            ),
          ),
        ],
      ),
    );
    if (onTap == null) return row;
    return InkWell(onTap: onTap, child: row);
  }
}

class MatchRing extends StatelessWidget {
  final int percent;
  final Color color;
  final Color trackColor;
  final Color textColor;
  final bool transparentInner;
  final double size;

  const MatchRing({
    super.key,
    required this.percent,
    required this.color,
    this.trackColor = AppColors.line,
    required this.textColor,
    this.transparentInner = false,
    this.size = 48,
  });

  @override
  Widget build(BuildContext context) {
    return SizedBox(
      width: size,
      height: size,
      child: CustomPaint(
        painter: _RingPainter(
          progress: (percent / 100.0).clamp(0.0, 1.0),
          color: color,
          trackColor: trackColor,
        ),
        child: Center(
          child: Container(
            width: size * 0.75,
            height: size * 0.75,
            decoration: BoxDecoration(
              shape: BoxShape.circle,
              color: transparentInner ? Colors.transparent : AppColors.card,
            ),
            alignment: Alignment.center,
            child: Text(
              '$percent%',
              style: TextStyle(
                fontSize: 11,
                fontWeight: FontWeight.w900,
                color: textColor,
              ),
            ),
          ),
        ),
      ),
    );
  }
}

class _RingPainter extends CustomPainter {
  final double progress;
  final Color color;
  final Color trackColor;

  _RingPainter({
    required this.progress,
    required this.color,
    required this.trackColor,
  });

  @override
  void paint(Canvas canvas, Size size) {
    final center = Offset(size.width / 2, size.height / 2);
    final radius = size.width / 2 - 3;
    const stroke = 5.5;

    canvas.drawCircle(
      center,
      radius,
      Paint()
        ..color = trackColor
        ..style = PaintingStyle.stroke
        ..strokeWidth = stroke,
    );
    canvas.drawArc(
      Rect.fromCircle(center: center, radius: radius),
      -math.pi / 2,
      2 * math.pi * progress,
      false,
      Paint()
        ..color = color
        ..style = PaintingStyle.stroke
        ..strokeWidth = stroke
        ..strokeCap = StrokeCap.round,
    );
  }

  @override
  bool shouldRepaint(covariant _RingPainter oldDelegate) =>
      oldDelegate.progress != progress || oldDelegate.color != color;
}

class TutorProfileCard extends StatelessWidget {
  final TutorModel tutor;
  final VoidCallback onTap;
  final VoidCallback? onBookDemo;
  final bool showTravelFee;
  final bool showSlotsMatch;

  const TutorProfileCard({
    super.key,
    required this.tutor,
    required this.onTap,
    this.onBookDemo,
    this.showTravelFee = false,
    this.showSlotsMatch = false,
  });

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(UserRole.parent);
    final avatarBg = tutor.avatarBg ?? accent.tint;
    final avatarFg = tutor.avatarTextColor ?? accent.dark;

    return AppCard(
      onTap: onTap,
      padding: const EdgeInsets.all(15),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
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
                      tutor.initials,
                      style: AppTheme.headingStyle(
                        fontSize: 18,
                        fontWeight: FontWeight.w700,
                        color: avatarFg,
                      ),
                    ),
                  ),
                  Positioned(
                    right: -2,
                    bottom: -2,
                    child: Container(
                      width: 19,
                      height: 19,
                      decoration: BoxDecoration(
                        shape: BoxShape.circle,
                        color: AppColors.ok,
                        border: Border.all(color: Colors.white, width: 2),
                      ),
                      alignment: Alignment.center,
                      child: const Text(
                        '✓',
                        style: TextStyle(
                          fontSize: 10,
                          color: Colors.white,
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
                    Text(
                      tutor.name,
                      style: AppTheme.headingStyle(
                        fontSize: 15.5,
                        fontWeight: FontWeight.w700,
                      ),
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
                            text: '★ ${tutor.rating}',
                            style: const TextStyle(
                              color: AppColors.warn,
                              fontWeight: FontWeight.w700,
                            ),
                          ),
                          TextSpan(
                            text: showTravelFee
                                ? ' (${tutor.reviewCount}) · ${tutor.distanceKm} km · ${tutor.travelFee == 0 ? "₹0 travel" : "+₹${tutor.travelFee} travel"}'
                                : ' (${tutor.reviewCount}) · ${tutor.subject} · ${tutor.distanceKm} km',
                          ),
                        ],
                      ),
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
                            text: showSlotsMatch
                                ? 'Matches your 5 pm slot: '
                                : 'Next free: ',
                          ),
                          TextSpan(
                            text: showSlotsMatch
                                ? tutor.matchingSlotsLabel
                                : tutor.nextFreeLabel,
                            style: const TextStyle(
                              color: AppColors.ok,
                              fontWeight: FontWeight.w700,
                            ),
                          ),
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
                    '₹${tutor.hourlyRate}',
                    style: AppTheme.headingStyle(
                      fontSize: 17,
                      fontWeight: FontWeight.w900,
                    ),
                  ),
                  const Text(
                    '/hour',
                    style: TextStyle(fontSize: 11, color: AppColors.muted),
                  ),
                ],
              ),
            ],
          ),
          if (tutor.tags.isNotEmpty) ...[
            const SizedBox(height: 11),
            Wrap(
              spacing: 6,
              runSpacing: 6,
              children: tutor.tags
                  .map((t) => TagBadge(
                        label: t.label,
                        tone: t.tone,
                        accent: accent,
                      ))
                  .toList(),
            ),
          ],
          if (onBookDemo != null) ...[
            const SizedBox(height: 11),
            AppButton(
              label: 'Book free demo',
              variant: AppButtonVariant.soft,
              onPressed: onBookDemo!,
            ),
          ],
        ],
      ),
    );
  }
}

class ParentBottomNav extends StatelessWidget {
  final int currentIndex;
  final ValueChanged<int> onTapTab;
  final VoidCallback onTapPostFab;
  final int myTutorsBadge;

  const ParentBottomNav({
    super.key,
    required this.currentIndex,
    required this.onTapTab,
    required this.onTapPostFab,
    this.myTutorsBadge = 1,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        color: AppColors.card,
        border: Border(top: BorderSide(color: AppColors.line)),
      ),
      padding: EdgeInsets.only(
        top: 8,
        bottom: MediaQuery.of(context).padding.bottom + 10,
      ),
      child: Row(
        children: [
          _NavItem(
            icon: Icons.home_rounded,
            label: 'Home',
            active: currentIndex == 0,
            color: AppColors.saffron,
            onTap: () => onTapTab(0),
          ),
          _NavItem(
            icon: Icons.calendar_today_rounded,
            label: 'My Tutors',
            active: currentIndex == 1,
            color: AppColors.saffron,
            badge: myTutorsBadge,
            onTap: () => onTapTab(1),
          ),
          GestureDetector(
            onTap: onTapPostFab,
            child: Transform.translate(
              offset: const Offset(0, -18),
              child: Container(
                width: 56,
                height: 56,
                decoration: BoxDecoration(
                  shape: BoxShape.circle,
                  color: AppColors.saffron,
                  border: Border.all(color: AppColors.bg, width: 4),
                  boxShadow: [
                    BoxShadow(
                      color: const Color(0xFF1B2A4A).withValues(alpha: 0.16),
                      blurRadius: 10,
                      offset: const Offset(0, 3),
                    ),
                  ],
                ),
                alignment: Alignment.center,
                child: const Icon(Icons.add, color: Colors.white, size: 28),
              ),
            ),
          ),
          _NavItem(
            icon: Icons.chat_bubble_outline_rounded,
            label: 'Chat',
            active: currentIndex == 2,
            color: AppColors.saffron,
            onTap: () => onTapTab(2),
          ),
          _NavItem(
            icon: Icons.person_outline_rounded,
            label: 'Profile',
            active: currentIndex == 3,
            color: AppColors.saffron,
            onTap: () => onTapTab(3),
          ),
        ],
      ),
    );
  }
}

class TutorBottomNav extends StatelessWidget {
  final int currentIndex;
  final ValueChanged<int> onTapTab;
  final int leadsBadge;

  const TutorBottomNav({
    super.key,
    required this.currentIndex,
    required this.onTapTab,
    this.leadsBadge = 2,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: const BoxDecoration(
        color: AppColors.card,
        border: Border(top: BorderSide(color: AppColors.line)),
      ),
      padding: EdgeInsets.only(
        top: 8,
        bottom: MediaQuery.of(context).padding.bottom + 10,
      ),
      child: Row(
        children: [
          _NavItem(
            icon: Icons.bolt_rounded,
            label: 'Leads',
            active: currentIndex == 0,
            color: AppColors.green,
            badge: leadsBadge,
            onTap: () => onTapTab(0),
          ),
          _NavItem(
            icon: Icons.calendar_today_rounded,
            label: 'Today',
            active: currentIndex == 1,
            color: AppColors.green,
            onTap: () => onTapTab(1),
          ),
          _NavItem(
            icon: Icons.chat_bubble_outline_rounded,
            label: 'Chat',
            active: currentIndex == 2,
            color: AppColors.green,
            onTap: () => onTapTab(2),
          ),
          _NavItem(
            icon: Icons.person_outline_rounded,
            label: 'Me',
            active: currentIndex == 3,
            color: AppColors.green,
            onTap: () => onTapTab(3),
          ),
        ],
      ),
    );
  }
}

class _NavItem extends StatelessWidget {
  final IconData icon;
  final String label;
  final bool active;
  final Color color;
  final int badge;
  final VoidCallback onTap;

  const _NavItem({
    required this.icon,
    required this.label,
    required this.active,
    required this.color,
    this.badge = 0,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final fg = active ? color : AppColors.muted;
    return Expanded(
      child: InkWell(
        onTap: onTap,
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            Stack(
              clipBehavior: Clip.none,
              children: [
                Icon(icon, color: fg, size: 22),
                if (badge > 0)
                  Positioned(
                    right: -8,
                    top: -4,
                    child: Container(
                      padding: const EdgeInsets.symmetric(
                        horizontal: 5,
                        vertical: 1,
                      ),
                      decoration: BoxDecoration(
                        color: AppColors.bad,
                        borderRadius: BorderRadius.circular(999),
                      ),
                      child: Text(
                        '$badge',
                        style: const TextStyle(
                          color: Colors.white,
                          fontSize: 9,
                          fontWeight: FontWeight.w700,
                        ),
                      ),
                    ),
                  ),
              ],
            ),
            const SizedBox(height: 3),
            Text(
              label,
              style: TextStyle(
                fontSize: 11,
                color: fg,
                fontWeight: active ? FontWeight.w700 : FontWeight.w500,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
