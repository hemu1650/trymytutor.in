import 'package:material_ui/material_ui.dart';

enum UserRole { parent, tutor }

/// Design tokens matching TryMyTutor Prototype 2 (warm saffron + chalkboard green + charcoal).
class AppColors {
  AppColors._();

  // Parent (Saffron)
  static const Color saffron = Color(0xFFE58A47);
  static const Color saffronDark = Color(0xFFC96F2E);
  static const Color saffronTint = Color(0xFFFAF0E6);

  // Tutor (Chalkboard Green)
  static const Color green = Color(0xFF2F6B57);
  static const Color greenDark = Color(0xFF24523F);
  static const Color greenTint = Color(0xFFE3F0EB);

  // Admin (Charcoal + Off-white backdrop)
  static const Color slate = Color(0xFF4A4A4A);
  static const Color slateDark = Color(0xFF2E2E2E);
  static const Color slateTint = Color(0xFFEFEDE8);
  static const Color backdrop = Color(0xFFF5F3EE);

  // Neutrals
  static const Color ink = Color(0xFF000000);
  static const Color text = Color(0xFF000000);
  static const Color muted = Color(0xFF555555);
  static const Color mutedLight = Color(0xFF6B6B6B);
  static const Color bg = Color(0xFFFFFFFF);
  static const Color card = Color(0xFFFFFFFF);
  static const Color line = Color(0xFFE5E5E5);
  static const Color lockedBg = Color(0xFFEDF0F3);

  // Semantic
  static const Color ok = Color(0xFF2E8B57);
  static const Color warn = Color(0xFFE8A33D);
  static const Color warnBg = Color(0xFFFBF0DC);
  static const Color warnText = Color(0xFFA87519);
  static const Color bad = Color(0xFFC0392B);
  static const Color badBg = Color(0xFFFAE5E3);

  // Avatar accent variations
  static const Color purpleAvatarText = Color(0xFF9C27B0);
  static const Color purpleAvatarBg = Color(0xFFF3E5F5);
  static const Color tealAvatarText = Color(0xFF00695C);
  static const Color tealAvatarBg = Color(0xFFE0F2F1);
}

class RoleAccent {
  final Color primary;
  final Color dark;
  final Color tint;

  const RoleAccent({
    required this.primary,
    required this.dark,
    required this.tint,
  });

  static RoleAccent forRole(UserRole role) {
    switch (role) {
      case UserRole.parent:
        return const RoleAccent(
          primary: AppColors.saffron,
          dark: AppColors.saffronDark,
          tint: AppColors.saffronTint,
        );
      case UserRole.tutor:
        return const RoleAccent(
          primary: AppColors.green,
          dark: AppColors.greenDark,
          tint: AppColors.greenTint,
        );
    }
  }
}

class AppTheme {
  AppTheme._();

  static TextStyle headingStyle({
    double fontSize = 18,
    FontWeight fontWeight = FontWeight.w700,
    Color color = AppColors.ink,
    double? height,
  }) {
    return TextStyle(
      fontFamily: 'Poppins',
      fontSize: fontSize,
      fontWeight: fontWeight,
      color: color,
      height: height,
    );
  }

  static TextStyle bodyStyle({
    double fontSize = 14,
    FontWeight fontWeight = FontWeight.w400,
    Color color = AppColors.text,
    double? height,
  }) {
    return TextStyle(
      fontFamily: 'Inter',
      fontSize: fontSize,
      fontWeight: fontWeight,
      color: color,
      height: height,
    );
  }

  static ThemeData buildTheme(UserRole role) {
    final accent = RoleAccent.forRole(role);

    return ThemeData(
      useMaterial3: true,
      fontFamily: 'Inter',
      scaffoldBackgroundColor: AppColors.bg,
      colorScheme: ColorScheme.light(
        primary: accent.primary,
        onPrimary: Colors.white,
        secondary: AppColors.green,
        surface: AppColors.bg,
        onSurface: AppColors.text,
        error: AppColors.bad,
      ),
      textTheme: const TextTheme(
        headlineMedium: TextStyle(
          fontFamily: 'Poppins',
          fontWeight: FontWeight.w800,
          color: AppColors.ink,
        ),
        titleLarge: TextStyle(
          fontFamily: 'Poppins',
          fontWeight: FontWeight.w700,
          color: AppColors.ink,
        ),
        titleMedium: TextStyle(
          fontFamily: 'Poppins',
          fontWeight: FontWeight.w600,
          color: AppColors.ink,
        ),
        bodyMedium: TextStyle(
          fontFamily: 'Inter',
          color: AppColors.text,
        ),
      ),
      dividerColor: AppColors.line,
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: AppColors.card,
        contentPadding: const EdgeInsets.all(14),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(13),
          borderSide: const BorderSide(color: AppColors.line, width: 1.5),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(13),
          borderSide: const BorderSide(color: AppColors.line, width: 1.5),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(13),
          borderSide: BorderSide(color: accent.primary, width: 1.5),
        ),
      ),
    );
  }
}
