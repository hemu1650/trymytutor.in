import 'package:flutter_test/flutter_test.dart';
import 'package:trymytutorapp/core/utils/validators.dart';
import 'package:trymytutorapp/main.dart';

void main() {
  group('Validators unit tests', () {
    test('validates Indian phone numbers properly', () {
      expect(Validators.validatePhone(''), 'Mobile number is required');
      expect(
        Validators.validatePhone('12345'),
        'Enter a valid 10-digit Indian mobile number',
      );
      expect(
        Validators.validatePhone('1234567890'),
        'Enter a valid 10-digit Indian mobile number',
      );
      expect(Validators.validatePhone('9811223344'), isNull);
      expect(Validators.validatePhone('+91 98112 23344'), isNull);
      expect(Validators.validatePhone('09811223344'), isNull);
    });

    test('validates 6-digit OTP properly', () {
      expect(Validators.validateOtp(''), 'OTP is required');
      expect(Validators.validateOtp('12345'), 'Enter the 6-digit numeric OTP');
      expect(Validators.validateOtp('12345a'), 'Enter the 6-digit numeric OTP');
      expect(Validators.validateOtp('123456'), isNull);
    });

    test('validates name and hourly rate properly', () {
      expect(Validators.validateName(''), 'Name is required');
      expect(Validators.validateName('A'), 'Name must be at least 2 characters');
      expect(Validators.validateName('Vikram Mehta'), isNull);
      expect(Validators.validateHourlyRate(''), 'Hourly rate is required');
      expect(
        Validators.validateHourlyRate('10'),
        'Enter a valid rate between ₹50 and ₹10,000',
      );
      expect(Validators.validateHourlyRate('450'), isNull);
    });
  });

  testWidgets('TryMyTutor parent guest browse & tutor OTP validation UI test',
      (WidgetTester tester) async {
    await tester.pumpWidget(const TryMyTutorApp());

    // Splash screen renders
    expect(find.text('Explore tutors near me'), findsOneWidget);
    expect(find.text('I have an account'), findsOneWidget);

    // Enter guest home
    await tester.tap(find.text('Explore tutors near me'));
    await tester.pumpAndSettle();
    expect(find.text('Find your tutor'), findsOneWidget);

    // Switch to Tutor via role menu -> must show OTP login screen
    await tester.tap(find.text('Role: Parent ▾'));
    await tester.pumpAndSettle();
    await tester.tap(find.text('Tutor'));
    await tester.pumpAndSettle();

    expect(find.text('Start teaching — verify OTP'), findsOneWidget);

    // Tapping verify without phone/OTP must trigger inline validation errors
    await tester.tap(find.text('Start teaching — verify OTP'));
    await tester.pumpAndSettle();

    expect(find.text('Mobile number is required'), findsOneWidget);
    expect(find.text('OTP is required'), findsOneWidget);
  });
}
