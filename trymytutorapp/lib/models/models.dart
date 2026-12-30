import 'package:material_ui/material_ui.dart';

class CategoryModel {
  final int id;
  final String name;
  final String icon;

  const CategoryModel({
    required this.id,
    required this.name,
    required this.icon,
  });

  factory CategoryModel.fromJson(Map<String, dynamic> json) {
    return CategoryModel(
      id: _toInt(json['id']) ?? 0,
      name: (json['name'] ?? 'Subject').toString(),
      icon: (json['icon'] ?? '📐').toString(),
    );
  }
}

class TutorTag {
  final String label;
  final TutorTagTone tone;

  const TutorTag(this.label, this.tone);
}

enum TutorTagTone { accent, green, orange, slate, red }

class TutorReview {
  final int stars;
  final String quote;
  final String author;
  final String duration;

  const TutorReview({
    required this.stars,
    required this.quote,
    required this.author,
    required this.duration,
  });

  factory TutorReview.fromJson(Map<String, dynamic> json) {
    return TutorReview(
      stars: _toInt(json['stars'] ?? json['rating']) ?? 5,
      quote: (json['quote'] ?? json['feedback'] ?? 'Great tutor').toString(),
      author: (json['author'] ?? json['parent_name'] ?? 'Parent').toString(),
      duration: (json['duration'] ?? 'verified').toString(),
    );
  }
}

class TutorModel {
  final String id;
  final String initials;
  final String name;
  final String subject;
  final double rating;
  final int reviewCount;
  final double distanceKm;
  final int hourlyRate;
  final int travelFee;
  final String nextFreeLabel;
  final String matchingSlotsLabel;
  final String educationAndLocation;
  final int studentsCount;
  final int hireRatePercent;
  final int replyMinutes;
  final int attendancePercent;
  final String bio;
  final String teachesSummary;
  final bool isInHouse;
  final bool isFemale;
  final Color? avatarBg;
  final Color? avatarTextColor;
  final List<TutorTag> tags;
  final List<TutorReview> reviews;

  const TutorModel({
    required this.id,
    required this.initials,
    required this.name,
    required this.subject,
    required this.rating,
    required this.reviewCount,
    required this.distanceKm,
    required this.hourlyRate,
    this.travelFee = 0,
    required this.nextFreeLabel,
    required this.matchingSlotsLabel,
    required this.educationAndLocation,
    required this.studentsCount,
    required this.hireRatePercent,
    required this.replyMinutes,
    required this.attendancePercent,
    required this.bio,
    required this.teachesSummary,
    this.isInHouse = false,
    this.isFemale = false,
    this.avatarBg,
    this.avatarTextColor,
    this.tags = const [],
    this.reviews = const [],
  });

  int get numericId => int.tryParse(id) ?? 101;

  factory TutorModel.fromJson(Map<String, dynamic> json) {
    final name = (json['name'] ?? 'Tutor').toString();
    final parts = name.trim().split(RegExp(r'\s+'));
    final initials = parts.length >= 2
        ? '${parts.first[0]}${parts.last[0]}'.toUpperCase()
        : (name.isNotEmpty ? name[0].toUpperCase() : 'T');
    final subject = (json['subject'] ?? json['subjects'] ?? 'Maths').toString();
    final classes = (json['classes'] ?? 'Classes 8–12').toString();
    final boards = (json['boards'] ?? 'CBSE').toString();
    final loc = (json['location'] ?? json['area_name'] ?? 'Delhi').toString();
    final exp = _toInt(json['experience_years']);
    final rate = _toInt(json['hourly_rate']) ?? 450;
    final dist = _toDouble(json['distance_km']) ?? 2.5;
    final rating = _toDouble(json['rating']) ?? 4.8;
    final reviewsCount = _toInt(json['reviews_count']) ?? 0;
    final nextSlot =
        (json['next_free_slot'] ?? 'Today 5 pm').toString();
    final rawReviews = json['reviews'] as List<dynamic>? ?? const [];

    return TutorModel(
      id: (json['id'] ?? json['tutor_id'] ?? '101').toString(),
      initials: initials,
      name: name,
      subject: subject.split(',').first.trim(),
      rating: rating,
      reviewCount: reviewsCount,
      distanceKm: dist,
      hourlyRate: rate,
      travelFee: dist > 7 ? 50 : 0,
      nextFreeLabel: nextSlot,
      matchingSlotsLabel: nextSlot,
      educationAndLocation:
          '${exp != null ? "$exp yrs · " : ""}$loc (${dist.toStringAsFixed(1)} km)',
      studentsCount: _toInt(json['students_count'] ?? json['student_taught']) ?? 25,
      hireRatePercent: _toInt(json['hire_rate']) ?? 90,
      replyMinutes: _toInt(json['reply_minutes']) ?? 10,
      attendancePercent: _toInt(json['attendance_percent']) ?? 95,
      bio: (json['about'] ?? json['about_tutor'] ?? 'Verified tutor on TryMyTutor.')
          .toString(),
      teachesSummary: '$subject · $classes · $boards',
      isInHouse: json['is_in_house'] == true,
      isFemale: (json['gender'] ?? '').toString().toUpperCase().startsWith('F'),
      tags: [
        if (exp != null) TutorTag('$exp yrs exp', TutorTagTone.slate),
        if (rating >= 4.7) const TutorTag('Top rated', TutorTagTone.green),
      ],
      reviews: rawReviews
          .whereType<Map<String, dynamic>>()
          .map(TutorReview.fromJson)
          .toList(),
    );
  }
}

class RequirementBid {
  final String id;
  final String tutorId;
  final String initials;
  final String tutorName;
  final double rating;
  final String tagline;
  final int bidAmount;
  final String deltaLabel;
  final bool isInHouse;
  final Color? avatarBg;
  final Color? avatarTextColor;

  const RequirementBid({
    required this.id,
    required this.tutorId,
    required this.initials,
    required this.tutorName,
    required this.rating,
    required this.tagline,
    required this.bidAmount,
    required this.deltaLabel,
    this.isInHouse = false,
    this.avatarBg,
    this.avatarTextColor,
  });

  factory RequirementBid.fromJson(Map<String, dynamic> json) {
    final name = (json['tutor_name'] ?? json['name'] ?? 'Tutor').toString();
    final parts = name.trim().split(RegExp(r'\s+'));
    final initials = parts.length >= 2
        ? '${parts.first[0]}${parts.last[0]}'.toUpperCase()
        : (name.isNotEmpty ? name[0].toUpperCase() : 'T');
    return RequirementBid(
      id: (json['bid_id'] ?? json['id'] ?? 'b1').toString(),
      tutorId: (json['tutor_id'] ?? '101').toString(),
      initials: initials,
      tutorName: name,
      rating: _toDouble(json['rating']) ?? 4.7,
      tagline: (json['pitch'] ?? json['tagline'] ?? 'Experienced tutor.')
          .toString(),
      bidAmount: _toInt(json['bid_amount']) ?? 450,
      deltaLabel: (json['delta_label'] ?? 'bid').toString(),
      isInHouse: json['is_in_house'] == true,
    );
  }
}

class ChatMessage {
  final String id;
  final String text;
  final String timeLabel;
  final bool isOutgoing;
  final bool isAttachment;

  const ChatMessage({
    required this.id,
    required this.text,
    required this.timeLabel,
    required this.isOutgoing,
    this.isAttachment = false,
  });

  factory ChatMessage.fromJson(
    Map<String, dynamic> json, {
    required String currentUserType,
  }) {
    final senderType = (json['sender_type'] ?? '').toString();
    final attachment = json['attachment']?.toString();
    return ChatMessage(
      id: (json['message_id'] ?? json['id'] ?? '').toString(),
      text: (json['message'] ?? attachment ?? '').toString(),
      timeLabel: (json['time'] ?? json['created_at'] ?? 'Now').toString(),
      isOutgoing: senderType == currentUserType,
      isAttachment: attachment != null && attachment.isNotEmpty,
    );
  }
}

class TutorLead {
  final String id;
  final String type;
  final int matchPercent;
  final String title;
  final String subtitle;
  final String slotFit;
  final String budgetRange;
  final String batchLabel;
  final int avgBid;
  final int minBid;
  final int maxBid;
  final String parentNote;
  final String? slaTimer;
  final bool isSkipped;
  final bool isBidPlaced;

  const TutorLead({
    required this.id,
    this.type = 'requirement',
    required this.matchPercent,
    required this.title,
    required this.subtitle,
    required this.slotFit,
    required this.budgetRange,
    required this.batchLabel,
    required this.avgBid,
    required this.minBid,
    required this.maxBid,
    required this.parentNote,
    this.slaTimer,
    this.isSkipped = false,
    this.isBidPlaced = false,
  });

  int get numericId => int.tryParse(id) ?? 1;

  factory TutorLead.fromJson(Map<String, dynamic> json) {
    final sec = _toInt(json['seconds_remaining']) ?? 0;
    final mins = (sec / 60).ceil();
    final loc = (json['location'] ?? 'Delhi').toString();
    final dist = (json['distance_km'] ?? '2.0').toString();
    final timing = (json['timing'] ?? 'Flexible').toString();
    final remarks = (json['remarks'] ?? '').toString();

    return TutorLead(
      id: (json['lead_id'] ?? json['id'] ?? '1').toString(),
      type: (json['type'] ?? 'requirement').toString(),
      matchPercent: _toInt(json['match_score']) ?? 85,
      title: (json['subject_class'] ?? 'Tuition Lead').toString(),
      subtitle: '$loc · $dist km · $timing',
      slotFit: (json['slot_fit'] ?? 'Matches your schedule').toString(),
      budgetRange: (json['budget'] ?? '₹400–500').toString(),
      batchLabel: (json['batch_label'] ?? 'Batch 1 of 10').toString(),
      avgBid: _toInt(json['avg_bid']) ?? 450,
      minBid: _toInt(json['min_bid']) ?? 400,
      maxBid: _toInt(json['max_bid']) ?? 500,
      parentNote:
          remarks.isNotEmpty && remarks != '0' ? remarks : 'Looking for an experienced tutor.',
      slaTimer: mins > 0 ? '⏱ Early bids win — $mins min left' : null,
      isSkipped: json['is_skipped'] == true,
      isBidPlaced: json['already_bid'] == true,
    );
  }

  TutorLead copyWith({bool? isSkipped, bool? isBidPlaced}) {
    return TutorLead(
      id: id,
      type: type,
      matchPercent: matchPercent,
      title: title,
      subtitle: subtitle,
      slotFit: slotFit,
      budgetRange: budgetRange,
      batchLabel: batchLabel,
      avgBid: avgBid,
      minBid: minBid,
      maxBid: maxBid,
      parentNote: parentNote,
      slaTimer: slaTimer,
      isSkipped: isSkipped ?? this.isSkipped,
      isBidPlaced: isBidPlaced ?? this.isBidPlaced,
    );
  }
}

class TutorAgendaItem {
  final String id;
  final String time;
  final String period;
  final String title;
  final String subtitle;
  final String badgeLabel;
  final bool isDemo;
  final bool isCompleted;

  const TutorAgendaItem({
    required this.id,
    required this.time,
    required this.period,
    required this.title,
    required this.subtitle,
    required this.badgeLabel,
    required this.isDemo,
    this.isCompleted = false,
  });

  factory TutorAgendaItem.fromJson(Map<String, dynamic> json) {
    final slot = (json['slot'] ?? json['time'] ?? '5:00 pm').toString();
    final parts = slot.split(' ');
    return TutorAgendaItem(
      id: (json['booking_id'] ?? json['id'] ?? '1').toString(),
      time: parts.isNotEmpty ? parts.first : '5:00',
      period: parts.length > 1 ? parts.last : 'pm',
      title: (json['title'] ?? json['student_name'] ?? 'Session').toString(),
      subtitle: (json['subtitle'] ?? json['location'] ?? '').toString(),
      badgeLabel: (json['type'] ?? 'Demo').toString(),
      isDemo: (json['type'] ?? 'demo').toString().toLowerCase() == 'demo',
      isCompleted: json['status'] == 'completed',
    );
  }

  TutorAgendaItem copyWith({bool? isCompleted}) {
    return TutorAgendaItem(
      id: id,
      time: time,
      period: period,
      title: title,
      subtitle: subtitle,
      badgeLabel: badgeLabel,
      isDemo: isDemo,
      isCompleted: isCompleted ?? this.isCompleted,
    );
  }
}

int? _toInt(dynamic v) {
  if (v == null) return null;
  if (v is int) return v;
  if (v is double) return v.round();
  return int.tryParse(v.toString().replaceAll(RegExp(r'[^0-9-]'), ''));
}

double? _toDouble(dynamic v) {
  if (v == null) return null;
  if (v is double) return v;
  if (v is int) return v.toDouble();
  return double.tryParse(v.toString());
}
