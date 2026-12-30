import 'dart:math' as math;
import 'package:material_ui/material_ui.dart';

/// Vector illustration matching the `#p2-splash` SVG scene in the prototype.
class SplashScene extends StatelessWidget {
  const SplashScene({super.key});

  @override
  Widget build(BuildContext context) {
    return CustomPaint(
      painter: _SplashScenePainter(),
      size: Size.infinite,
    );
  }
}

class _SplashScenePainter extends CustomPainter {
  @override
  void paint(Canvas canvas, Size size) {
    final sx = size.width / 392.0;
    final sy = size.height / 640.0;

    Offset p(double x, double y) => Offset(x * sx, y * sy);

    // Sun
    canvas.drawCircle(
      p(330, 90),
      34 * sx,
      Paint()..color = const Color(0xFFFAE2C8).withValues(alpha: 0.8),
    );

    // Back hill
    final hill1 = Path()
      ..moveTo(0, 432 * sy)
      ..quadraticBezierTo(110 * sx, 388 * sy, 220 * sx, 420 * sy)
      ..quadraticBezierTo(306 * sx, 444 * sy, 392 * sx, 410 * sy)
      ..lineTo(392 * sx, size.height)
      ..lineTo(0, size.height)
      ..close();
    canvas.drawPath(hill1, Paint()..color = const Color(0xFFDDEBE3));

    // Front hill
    final hill2 = Path()
      ..moveTo(0, 464 * sy)
      ..quadraticBezierTo(130 * sx, 428 * sy, 260 * sx, 454 * sy)
      ..quadraticBezierTo(326 * sx, 468 * sy, 392 * sx, 446 * sy)
      ..lineTo(392 * sx, size.height)
      ..lineTo(0, size.height)
      ..close();
    canvas.drawPath(hill2, Paint()..color = const Color(0xFFC9DFD2));

    // Dashed paths
    _drawDashedLine(
      canvas,
      p(104, 414),
      p(146, 420),
      Paint()
        ..color = const Color(0xFFB8A98E)
        ..strokeWidth = 1.5 * sx
        ..style = PaintingStyle.stroke,
    );

    final curvePath = Path()
      ..moveTo(188 * sx, 412 * sy)
      ..quadraticBezierTo(224 * sx, 388 * sy, 268 * sx, 392 * sy);
    _drawDashedPath(
      canvas,
      curvePath,
      Paint()
        ..color = const Color(0xFFB8A98E)
        ..strokeWidth = 1.5 * sx
        ..style = PaintingStyle.stroke,
    );

    // Home (left) at (40, 372)
    canvas.save();
    canvas.translate(40 * sx, 372 * sy);
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTWH(0, 20 * sy, 52 * sx, 40 * sy),
        Radius.circular(3 * sx),
      ),
      Paint()..color = Colors.white,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTWH(0, 20 * sy, 52 * sx, 40 * sy),
        Radius.circular(3 * sx),
      ),
      Paint()
        ..color = const Color(0xFFD8CFBE)
        ..style = PaintingStyle.stroke
        ..strokeWidth = 1 * sx,
    );
    final roof = Path()
      ..moveTo(-6 * sx, 22 * sy)
      ..lineTo(26 * sx, -2 * sy)
      ..lineTo(58 * sx, 22 * sy);
    canvas.drawPath(
      roof,
      Paint()
        ..color = const Color(0xFFC96F2E)
        ..style = PaintingStyle.stroke
        ..strokeWidth = 3.6 * sx
        ..strokeCap = StrokeCap.round
        ..strokeJoin = StrokeJoin.round,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTWH(20 * sx, 34 * sy, 12 * sx, 26 * sy),
        Radius.circular(2 * sx),
      ),
      Paint()..color = const Color(0xFFE58A47),
    );
    for (final wx in [5.0, 38.0]) {
      canvas.drawRRect(
        RRect.fromRectAndRadius(
          Rect.fromLTWH(wx * sx, 30 * sy, 9 * sx, 9 * sy),
          Radius.circular(1.5 * sx),
        ),
        Paint()..color = const Color(0xFFFAE2C8),
      );
    }
    canvas.restore();

    // Student walking (center) at (160, 420)
    canvas.save();
    canvas.translate(160 * sx, 420 * sy);
    canvas.drawCircle(
      Offset(0, -13 * sy),
      6 * sx,
      Paint()..color = const Color(0xFF8A5A3B),
    );
    final body = Path()
      ..moveTo(-6.5 * sx, 6 * sy)
      ..quadraticBezierTo(0, -7 * sy, 6.5 * sx, 6 * sy)
      ..close();
    canvas.drawPath(body, Paint()..color = const Color(0xFF2F6B57));
    canvas.save();
    canvas.translate(8 * sx, -7 * sy);
    canvas.rotate(-14 * math.pi / 180);
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTWH(0, 0, 8.5 * sx, 11 * sy),
        Radius.circular(1.5 * sx),
      ),
      Paint()..color = const Color(0xFFE58A47),
    );
    canvas.restore();
    canvas.restore();

    // Laptop / Online class (right) at (268, 360)
    canvas.save();
    canvas.translate(268 * sx, 360 * sy);
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTWH(0, 0, 86 * sx, 56 * sy),
        Radius.circular(5 * sx),
      ),
      Paint()..color = Colors.white,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTWH(0, 0, 86 * sx, 56 * sy),
        Radius.circular(5 * sx),
      ),
      Paint()
        ..color = const Color(0xFFD8CFBE)
        ..style = PaintingStyle.stroke
        ..strokeWidth = 1 * sx,
    );
    canvas.drawRRect(
      RRect.fromRectAndRadius(
        Rect.fromLTWH(6 * sx, 6 * sy, 74 * sx, 38 * sy),
        Radius.circular(3 * sx),
      ),
      Paint()..color = const Color(0xFFE9F2EC),
    );
    canvas.drawCircle(
      Offset(30 * sx, 20 * sy),
      7 * sx,
      Paint()..color = const Color(0xFF8A5A3B),
    );
    final tutorBody = Path()
      ..moveTo(20 * sx, 40 * sy)
      ..quadraticBezierTo(30 * sx, 26 * sy, 40 * sx, 40 * sy)
      ..close();
    canvas.drawPath(tutorBody, Paint()..color = const Color(0xFF2F6B57));
    for (final (y, w, hex) in [
      (14.0, 22.0, 0xFFB5CDC2),
      (22.0, 16.0, 0xFFB5CDC2),
      (30.0, 19.0, 0xFFE5C9A8),
    ]) {
      canvas.drawRRect(
        RRect.fromRectAndRadius(
          Rect.fromLTWH(50 * sx, y * sy, w * sx, 3.5 * sy),
          Radius.circular(1.75 * sx),
        ),
        Paint()..color = Color(hex),
      );
    }
    final base = Path()
      ..moveTo(-8 * sx, 62 * sy)
      ..lineTo(94 * sx, 62 * sy)
      ..lineTo(88 * sx, 56 * sy)
      ..lineTo(-2 * sx, 56 * sy)
      ..close();
    canvas.drawPath(base, Paint()..color = const Color(0xFFEAE3D6));
    canvas.drawCircle(
      Offset(76 * sx, 10 * sy),
      2.6 * sx,
      Paint()..color = const Color(0xFFD85A30),
    );
    canvas.restore();
  }

  void _drawDashedLine(Canvas canvas, Offset a, Offset b, Paint paint) {
    final path = Path()
      ..moveTo(a.dx, a.dy)
      ..lineTo(b.dx, b.dy);
    _drawDashedPath(canvas, path, paint);
  }

  void _drawDashedPath(Canvas canvas, Path path, Paint paint) {
    for (final metric in path.computeMetrics()) {
      var dist = 0.0;
      while (dist < metric.length) {
        final next = (dist + 4).clamp(0.0, metric.length);
        canvas.drawPath(metric.extractPath(dist, next), paint);
        dist += 9;
      }
    }
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => false;
}
