/// Shared input validators matching backend rules (AuthController / ParentController / TutorController).
class Validators {
  Validators._();

  /// Normalizes a phone string and returns 10-digit Indian mobile if valid, else null.
  static String? normalizeIndianPhone(String? raw) {
    if (raw == null) return null;
    var digits = raw.replaceAll(RegExp(r'\D+'), '');
    if (digits.length == 12 && digits.startsWith('91')) {
      digits = digits.substring(2);
    } else if (digits.length == 11 && digits.startsWith('0')) {
      digits = digits.substring(1);
    }
    if (RegExp(r'^[6-9]\d{9}$').hasMatch(digits)) {
      return digits;
    }
    return null;
  }

  static String? validatePhone(String? value) {
    if (value == null || value.trim().isEmpty) {
      return 'Mobile number is required';
    }
    if (normalizeIndianPhone(value) == null) {
      return 'Enter a valid 10-digit Indian mobile number';
    }
    return null;
  }

  static String? validateOtp(String? value) {
    final v = value?.trim() ?? '';
    if (v.isEmpty) return 'OTP is required';
    if (!RegExp(r'^\d{6}$').hasMatch(v)) {
      return 'Enter the 6-digit numeric OTP';
    }
    return null;
  }

  static String? validateName(
    String? value, {
    bool required = true,
    int minLen = 2,
    int maxLen = 100,
  }) {
    final v = value?.trim() ?? '';
    if (v.isEmpty) {
      return required ? 'Name is required' : null;
    }
    if (v.length < minLen) {
      return 'Name must be at least $minLen characters';
    }
    if (v.length > maxLen) {
      return 'Name must be at most $maxLen characters';
    }
    return null;
  }

  static String? validateRequiredText(
    String? value, {
    required String fieldName,
    int minLen = 3,
    int maxLen = 250,
  }) {
    final v = value?.trim() ?? '';
    if (v.isEmpty) return '$fieldName is required';
    if (v.length < minLen) {
      return '$fieldName must be at least $minLen characters';
    }
    if (v.length > maxLen) {
      return '$fieldName must be under $maxLen characters';
    }
    return null;
  }

  static String? validateHourlyRate(String? value) {
    final v = value?.trim() ?? '';
    if (v.isEmpty) return 'Hourly rate is required';
    final n = int.tryParse(v);
    if (n == null || n < 50 || n > 10000) {
      return 'Enter a valid rate between ₹50 and ₹10,000';
    }
    return null;
  }
}
