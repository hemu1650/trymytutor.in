import 'api_client.dart';

/// Typed REST wrapper for TryMyTutor Mobile App APIs (v1 / v1.1).
class TryMyTutorApi {
  TryMyTutorApi(this.client);

  final ApiClient client;

  // ---------------- 1. Authentication ----------------

  Future<Map<String, dynamic>> sendOtp({
    required String phone,
    required String role,
  }) {
    return client.post('/api/v1/auth/send-otp', body: {
      'phone': phone,
      'role': role,
    });
  }

  Future<Map<String, dynamic>> login({
    required String phone,
    required String otp,
    required String role,
    String? name,
  }) async {
    final res = await client.post('/api/v1/auth/login', body: {
      'phone': phone,
      'otp': otp,
      'role': role,
      if (name != null && name.trim().isNotEmpty) 'name': name.trim(),
    });
    final access = (res['access_token'] ?? res['token'])?.toString();
    final refresh = res['refresh_token']?.toString();
    if (access != null && access.isNotEmpty) {
      client.setTokens(accessToken: access, refreshToken: refresh);
    }
    return res;
  }

  Future<Map<String, dynamic>> logout({bool allDevices = false}) async {
    final res = await client.post('/api/v1/auth/logout', body: {
      if (allDevices) 'all_devices': true,
    });
    client.clearTokens();
    return res;
  }

  Future<Map<String, dynamic>> getMe() => client.get('/api/v1/auth/me');

  // ---------------- 2. Discovery & Search ----------------

  Future<Map<String, dynamic>> getCategories() =>
      client.get('/api/v1/discovery/categories');

  Future<Map<String, dynamic>> getSkills({int? categoryId, String? query}) =>
      client.get('/api/v1/discovery/skills', query: {
        'category_id': ?categoryId,
        if (query != null && query.isNotEmpty) 'query': query,
      });

  Future<Map<String, dynamic>> searchLocations(String query) =>
      client.get('/api/v1/discovery/locations', query: {'query': query});

  // ---------------- 3. Parent / Student Flow ----------------

  Future<Map<String, dynamic>> searchTutors({
    String? subject,
    int? categoryId,
    int? maxRate,
    String? gender,
    int page = 1,
  }) async {
    final query = {
      if (subject != null && subject.isNotEmpty) 'subject': subject,
      if (categoryId != null && categoryId > 0) 'category_id': categoryId,
      if (maxRate != null && maxRate > 0) 'max_rate': maxRate,
      if (gender != null && gender.isNotEmpty) 'gender': gender,
      'page': page,
    };
    final res = await client.get('/api/v1/public/search-tutors', query: query);
    if (res.containsKey('tutors')) return res;
    return client.get('/api/v1/parent/search-tutors', query: query);
  }

  Future<Map<String, dynamic>> getTutorProfile(int tutorId) async {
    final res = await client.get('/api/v1/public/tutor-profile',
        query: {'tutor_id': tutorId});
    if (res.containsKey('tutor') || res.containsKey('profile')) return res;
    return client.get('/api/v1/parent/tutors', query: {'tutor_id': tutorId});
  }

  Future<Map<String, dynamic>> bookDemo({
    required int parentId,
    required int tutorId,
    required String date,
    required String slot,
    String? remarks,
    int? requirementId,
  }) {
    return client.post('/api/v1/parent/book-demo', body: {
      'parent_id': parentId,
      'tutor_id': tutorId,
      'date': date,
      'slot': slot,
      if (remarks != null && remarks.isNotEmpty) 'remarks': remarks,
      'requirement_id': ?requirementId,
    });
  }

  Future<Map<String, dynamic>> postRequirement({
    required int parentId,
    required String subjectClass,
    required String timing,
    required String budget,
    String? remarks,
  }) {
    return client.post('/api/v1/parent/post-requirement', body: {
      'parent_id': parentId,
      'subject_class': subjectClass,
      'timing': timing,
      'budget': budget,
      if (remarks != null && remarks.isNotEmpty) 'remarks': remarks,
    });
  }

  Future<Map<String, dynamic>> getRequirements() =>
      client.get('/api/v1/parent/requirements');

  Future<Map<String, dynamic>> getAuctionBids(
    int requirementId, {
    String sort = 'best',
  }) {
    return client.get('/api/v1/parent/auction-bids', query: {
      'requirement_id': requirementId,
      'sort': sort,
    });
  }

  Future<Map<String, dynamic>> getMyTutors(int parentId) =>
      client.get('/api/v1/parent/my-tutors', query: {'parent_id': parentId});

  Future<Map<String, dynamic>> rescheduleBooking({
    required int bookingId,
    required String newDate,
    required String newSlot,
  }) {
    return client.post('/api/v1/parent/reschedule-booking', body: {
      'booking_id': bookingId,
      'new_date': newDate,
      'new_slot': newSlot,
    });
  }

  Future<Map<String, dynamic>> cancelBooking(int bookingId) =>
      client.post('/api/v1/parent/cancel-booking', body: {
        'booking_id': bookingId,
      });

  Future<Map<String, dynamic>> rateBooking({
    required int bookingId,
    required String attendance, // present | absent
    int? rating,
    List<String>? tags,
  }) {
    return client.post('/api/v1/parent/rate-booking', body: {
      'booking_id': bookingId,
      'attendance': attendance,
      'status': attendance == 'present' ? 'completed' : 'absent',
      'rating': ?rating,
      if (tags != null) 'tags': tags.join(', '),
    });
  }

  Future<Map<String, dynamic>> getParentProfile(int parentId) =>
      client.get('/api/v1/parent/profile', query: {'parent_id': parentId});

  Future<Map<String, dynamic>> updateParentProfile({
    required int parentId,
    required String name,
    required String location,
    required String classPref,
    required String boardPref,
    required String budgetPref,
  }) {
    return client.post('/api/v1/parent/update-profile', body: {
      'parent_id': parentId,
      'name': name,
      'location': location,
      'class_pref': classPref,
      'board_pref': boardPref,
      'budget_pref': budgetPref,
    });
  }

  // ---------------- 4. Tutor Flow ----------------

  Future<Map<String, dynamic>> getTutorChecklist(int tutorId) =>
      client.get('/api/v1/tutor/checklist', query: {'tutor_id': tutorId});

  Future<Map<String, dynamic>> updateTutorSubjects({
    required int tutorId,
    required List<String> subjects,
    required List<String> classes,
    required List<String> boards,
  }) {
    return client.post('/api/v1/tutor/update-subjects', body: {
      'tutor_id': tutorId,
      'subjects': subjects.join(', '),
      'classes': classes.join(', '),
      'boards': boards.join(', '),
    });
  }

  Future<Map<String, dynamic>> updateTutorAvailability({
    required int tutorId,
    required String availableSlots,
    required int radiusKm,
    int? hourlyRate,
  }) {
    return client.post('/api/v1/tutor/update-availability', body: {
      'tutor_id': tutorId,
      'available_slots': availableSlots,
      'radius_km': radiusKm,
      if (hourlyRate != null) 'hourly_rate': hourlyRate.toString(),
    });
  }

  Future<Map<String, dynamic>> acceptAgreement() =>
      client.post('/api/v1/tutor/accept-agreement', body: {'accepted': true});

  Future<Map<String, dynamic>> getMatchingLeads(int tutorId) =>
      client.get('/api/v1/tutor/matching-leads', query: {'tutor_id': tutorId});

  Future<Map<String, dynamic>> getLeadDetails(int leadId,
      {String type = 'requirement'}) =>
      client.get('/api/v1/tutor/lead-details', query: {
        'lead_id': leadId,
        'type': type,
      });

  Future<Map<String, dynamic>> submitBid({
    required int requirementId,
    required int tutorId,
    required int bidAmount,
    required String pitch,
  }) {
    return client.post('/api/v1/tutor/submit-bid', body: {
      'requirement_id': requirementId,
      'tutor_id': tutorId,
      'bid_amount': bidAmount,
      'pitch': pitch,
    });
  }

  Future<Map<String, dynamic>> skipLead(int leadId, {bool undo = false}) =>
      client.post('/api/v1/tutor/skip-lead', body: {
        'lead_id': leadId,
        if (undo) 'undo': true,
      });

  Future<Map<String, dynamic>> getTutorAgenda(int tutorId) =>
      client.get('/api/v1/tutor/agenda', query: {'tutor_id': tutorId});

  Future<Map<String, dynamic>> respondBooking({
    required int bookingId,
    required String response, // accept | decline
  }) {
    return client.post('/api/v1/tutor/respond-booking', body: {
      'booking_id': bookingId,
      'response': response,
    });
  }

  Future<Map<String, dynamic>> completeBooking(int bookingId) =>
      client.post('/api/v1/tutor/complete-booking', body: {
        'booking_id': bookingId,
      });

  Future<Map<String, dynamic>> getTutorOwnProfile(int tutorId) =>
      client.get('/api/v1/tutor/profile', query: {'tutor_id': tutorId});

  Future<Map<String, dynamic>> updateTutorProfile({
    required int tutorId,
    required String name,
    required int hourlyRate,
    required String physicalAddress,
    required String aboutTutor,
  }) {
    return client.post('/api/v1/tutor/update-profile', body: {
      'tutor_id': tutorId,
      'name': name,
      'hourly_rate': hourlyRate.toString(),
      'physical_address': physicalAddress,
      'about_tutor': aboutTutor,
    });
  }

  // ---------------- 5. Chat Engine ----------------

  Future<Map<String, dynamic>> getConversations({
    required String userType,
    required int userId,
  }) {
    return client.get('/api/v1/chat/conversations', query: {
      'user_type': userType,
      'user_id': userId,
    });
  }

  Future<Map<String, dynamic>> getChatHistory({
    required int parentId,
    required int tutorId,
    int? afterId,
  }) {
    return client.get('/api/v1/chat/history', query: {
      'parent_id': parentId,
      'tutor_id': tutorId,
      'after_id': ?afterId,
    });
  }

  Future<Map<String, dynamic>> sendChatMessage({
    required String senderType,
    required int senderId,
    required String receiverType,
    required int receiverId,
    required String message,
  }) {
    return client.post('/api/v1/chat/send', body: {
      'sender_type': senderType,
      'sender_id': senderId,
      'receiver_type': receiverType,
      'receiver_id': receiverId,
      'message': message,
    });
  }
}
