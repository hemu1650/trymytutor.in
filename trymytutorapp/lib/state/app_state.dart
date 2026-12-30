import 'package:material_ui/material_ui.dart';
import '../core/services/api_client.dart';
import '../core/services/trymytutor_api.dart';
import '../core/theme/app_theme.dart';
import '../models/models.dart';

class AppState extends ChangeNotifier {
  AppState({ApiClient? apiClient})
      : apiClient = apiClient ?? ApiClient() {
    api = TryMyTutorApi(this.apiClient);
  }

  final ApiClient apiClient;
  late final TryMyTutorApi api;

  UserRole _role = UserRole.parent;
  UserRole get role => _role;

  bool _isBusy = false;
  bool get isBusy => _isBusy;

  String? _lastError;
  String? get lastError => _lastError;

  // Navigation tab indices
  bool _parentEntered = false;
  bool get parentEntered => _parentEntered;

  int _parentTab = 0; // 0: Home, 1: My Tutors, 2: Chat, 3: Profile
  int get parentTab => _parentTab;

  int _tutorTab = 0; // 0: Leads, 1: Today, 2: Chat, 3: Me
  int get tutorTab => _tutorTab;

  bool _tutorIsLive = false;
  bool get tutorIsLive => _tutorIsLive;

  // Authenticated user state
  bool _isSignedIn = false;
  bool get isSignedIn => _isSignedIn;

  int _parentId = 0;
  int get parentId => _parentId;

  int _tutorId = 0;
  int get tutorId => _tutorId;

  String _userName = '';
  String get userName => _userName.isNotEmpty ? _userName : 'User';

  String _userPhone = '';
  String get userPhone => _userPhone;

  String _location = 'Lajpat Nagar, Delhi';
  String get location => _location;

  String _classPref = 'Class 10';
  String _boardPref = 'CBSE';
  String get classPref => _classPref;
  String get boardPref => _boardPref;

  // Discovery categories
  List<CategoryModel> _categories = const [];
  List<CategoryModel> get categories => _categories;

  String _selectedCategory = '';
  String get selectedCategory => _selectedCategory;

  String _searchQuery = '';
  String get searchQuery => _searchQuery;

  bool _notificationsEnabled = true;
  bool get notificationsEnabled => _notificationsEnabled;

  int _tutorHourlyRate = 450;
  String _tutorAddress = 'Kalkaji, Delhi';
  String _tutorBio = 'CBSE board specialist for Classes 9–12.';
  double _tutorRating = 4.9;
  int _tutorStudentsCount = 38;
  int _tutorHireRate = 92;
  int _tutorAttendance = 96;

  int get tutorHourlyRate => _tutorHourlyRate;
  String get tutorAddress => _tutorAddress;
  String get tutorBio => _tutorBio;
  double get tutorRating => _tutorRating;
  int get tutorStudentsCount => _tutorStudentsCount;
  int get tutorHireRate => _tutorHireRate;
  int get tutorAttendance => _tutorAttendance;

  String _selectedResultsFilter = 'Best match';
  String get selectedResultsFilter => _selectedResultsFilter;

  String _selectedAuctionSort = 'Best match';
  String get selectedAuctionSort => _selectedAuctionSort;

  TutorModel? _selectedTutor;
  TutorModel? get selectedTutor => _selectedTutor;

  // Parent bookings & sessions
  List<Map<String, dynamic>> _myBookings = [];
  List<Map<String, dynamic>> get myBookings => _myBookings;

  int _activeBookingId = 0;
  int get activeBookingId => _activeBookingId;

  bool _sessionMarkedPresent = false;
  bool get sessionMarkedPresent => _sessionMarkedPresent;

  int _lastRating = 5;
  int get lastRating => _lastRating;

  // Parent post requirement & auction
  int _activeRequirementId = 0;
  int get activeRequirementId => _activeRequirementId;

  int _auctionBidsCount = 0;
  int _auctionAvgBid = 0;
  int _auctionNotifiedCount = 10;
  int _auctionBatchCountdownMin = 38;
  int get auctionBidsCount => _auctionBidsCount;
  int get auctionAvgBid => _auctionAvgBid;
  int get auctionNotifiedCount => _auctionNotifiedCount;
  int get auctionBatchCountdownMin => _auctionBatchCountdownMin;

  String _reqWhat = 'Maths · Class 10 · CBSE';
  String _reqWhen = 'Mon / Wed / Fri · 5–6 pm · 1 hr';
  String _reqBudget = '₹350–500';
  String _reqNote = '';
  String get reqWhat => _reqWhat;
  String get reqWhen => _reqWhen;
  String get reqBudget => _reqBudget;
  String get reqNote => _reqNote;

  // Tutor onboarding checklist & preferences
  bool _basicsDone = false;
  bool _subjectsDone = false;
  bool _availabilityDone = false;
  bool _agreementDone = false;

  bool get basicsDone => _basicsDone;
  bool get subjectsDone => _subjectsDone;
  bool get availabilityDone => _availabilityDone;
  bool get agreementDone => _agreementDone;

  int _apiChecklistPercent = 0;
  int get tutorCompletionPercent {
    if (_apiChecklistPercent > 0) return _apiChecklistPercent;
    var done = 0;
    if (_basicsDone) done += 25;
    if (_subjectsDone) done += 25;
    if (_availabilityDone) done += 25;
    if (_agreementDone) done += 25;
    return done;
  }

  final Set<String> _selectedSubjects = {'Maths', 'Physics'};
  final Set<String> _selectedClasses = {'8', '9', '10', '11', '12'};
  final Set<String> _selectedBoards = {'CBSE', 'ICSE'};

  Set<String> get selectedSubjects => _selectedSubjects;
  Set<String> get selectedClasses => _selectedClasses;
  Set<String> get selectedBoards => _selectedBoards;

  final List<List<bool>> _availabilityGrid = [
    [true, true, true, true, true, false, false],
    [true, true, true, true, true, false, false],
    [true, false, true, false, true, false, false],
  ];
  List<List<bool>> get availabilityGrid => _availabilityGrid;

  String _availabilityPreset = 'Evenings';
  String get availabilityPreset => _availabilityPreset;

  int _travelRadiusKm = 6;
  int get travelRadiusKm => _travelRadiusKm;

  // Tutors & bids from backend
  List<TutorModel> _tutors = [];
  List<TutorModel> get tutors => _tutors;

  List<RequirementBid> _auctionBids = [];
  List<RequirementBid> get auctionBids => _auctionBids;

  // Chat messages from backend
  List<ChatMessage> _messages = [];
  List<ChatMessage> get messages => List.unmodifiable(_messages);

  // Tutor Leads from backend
  List<TutorLead> _leads = [];
  List<TutorLead> get leads => List.unmodifiable(_leads);

  TutorLead? _selectedLead;
  TutorLead? get selectedLead => _selectedLead;

  // Tutor Today's Agenda from backend
  List<TutorAgendaItem> _agenda = [];
  List<TutorAgendaItem> get agenda => List.unmodifiable(_agenda);

  void _setBusy(bool v) {
    _isBusy = v;
    if (v) _lastError = null;
    notifyListeners();
  }

  // ---------------- Role & Nav ----------------
  void setRole(UserRole newRole) {
    _role = newRole;
    notifyListeners();
  }

  void enterParentApp() {
    _parentEntered = true;
    _parentTab = 0;
    notifyListeners();
  }

  void setParentTab(int idx) {
    _parentTab = idx;
    notifyListeners();
    if (idx == 1 && _isSignedIn) loadMyTutors();
    if (idx == 2 && _isSignedIn) loadChatHistory();
    if (idx == 3 && _isSignedIn) loadParentProfile();
  }

  void setTutorTab(int idx) {
    _tutorTab = idx;
    notifyListeners();
    if (idx == 0 && _isSignedIn) loadTutorLeads();
    if (idx == 1 && _isSignedIn) loadTutorAgenda();
    if (idx == 2 && _isSignedIn) loadChatHistory();
    if (idx == 3 && _isSignedIn) loadTutorOwnProfile();
  }

  void setLocation(String loc) {
    _location = loc;
    notifyListeners();
  }

  void toggleNotifications() {
    _notificationsEnabled = !_notificationsEnabled;
    notifyListeners();
  }

  void setSearchQuery(String query) {
    _searchQuery = query.trim();
    notifyListeners();
    loadTutors(subject: _searchQuery.isNotEmpty ? _searchQuery : null);
  }

  Future<List<String>> searchLocations(String query) async {
    try {
      final res = await api.searchLocations(query);
      final list = res['locations'] as List<dynamic>? ?? [];
      return list.map((e) {
        if (e is Map<String, dynamic>) {
          final name = e['name'] ?? e['area'] ?? e['locality'] ?? '';
          final pin = e['pincode'] ?? '';
          return pin.toString().isNotEmpty ? '$name ($pin)' : name.toString();
        }
        return e.toString();
      }).where((s) => s.trim().isNotEmpty).toList();
    } catch (_) {
      return [];
    }
  }

  Future<List<String>> searchSkills(String query) async {
    try {
      final res = await api.getSkills(query: query);
      final list = res['skills'] as List<dynamic>? ?? [];
      return list
          .map((e) => e is Map<String, dynamic>
              ? (e['name'] ?? e['skill_name'] ?? '').toString()
              : e.toString())
          .where((s) => s.trim().isNotEmpty)
          .toList();
    } catch (_) {
      return [];
    }
  }

  void setSelectedCategory(String cat) {
    _selectedCategory = cat;
    notifyListeners();
    loadTutors(subject: cat);
  }

  void setResultsFilter(String filter) {
    _selectedResultsFilter = filter;
    notifyListeners();
    int? maxRate;
    String? gender;
    if (filter == '≤ ₹500') maxRate = 500;
    if (filter == 'Female') gender = 'F';
    loadTutors(maxRate: maxRate, gender: gender);
  }

  void setAuctionSort(String sort) {
    _selectedAuctionSort = sort;
    notifyListeners();
    final sortKey = sort == 'Lowest price'
        ? 'price'
        : (sort == 'Top rated' ? 'rating' : 'best');
    if (_activeRequirementId > 0) {
      loadAuctionBids(sort: sortKey);
    }
  }

  void selectTutor(TutorModel tutor) {
    _selectedTutor = tutor;
    notifyListeners();
    loadTutorDetail(tutor.numericId);
  }

  // ---------------- Auth APIs ----------------
  Future<String> sendOtp({required String phone, required String role}) async {
    _setBusy(true);
    try {
      final res = await api.sendOtp(phone: phone.trim(), role: role);
      final otp = res['test_otp'] ?? res['dev_otp'];
      if (otp != null) {
        return '${res['message'] ?? 'OTP sent'} (OTP: $otp)';
      }
      return (res['message'] ?? 'OTP sent to $phone').toString();
    } finally {
      _setBusy(false);
    }
  }

  Future<String> loginWithOtp({
    required String phone,
    required String otp,
    required String role,
    String? name,
  }) async {
    _setBusy(true);
    try {
      final res = await api.login(
        phone: phone.trim(),
        otp: otp.trim(),
        role: role,
        name: name,
      );
      _isSignedIn = true;
      _userPhone = phone.trim();
      final user = res['user'] as Map<String, dynamic>?;
      if (user != null) {
        final id = int.tryParse(user['id']?.toString() ?? '');
        if (role == 'parent' && id != null) _parentId = id;
        if (role == 'tutor' && id != null) {
          _tutorId = id;
          _tutorIsLive =
              user['live'] == true || user['interviewed'] == 'Yes';
        }
        if (user['name'] != null && user['name'].toString().isNotEmpty) {
          _userName = user['name'].toString();
        }
        if (user['location'] != null &&
            user['location'].toString().isNotEmpty) {
          _location = user['location'].toString();
        }
      } else if (name != null && name.trim().isNotEmpty) {
        _userName = name.trim();
      }
      notifyListeners();
      return (res['message'] ?? 'Login successful').toString();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> logout() async {
    _setBusy(true);
    try {
      await api.logout();
    } catch (_) {
      apiClient.clearTokens();
    } finally {
      _isSignedIn = false;
      _parentEntered = false;
      _parentTab = 0;
      _tutorTab = 0;
      _tutorIsLive = false;
      _parentId = 0;
      _tutorId = 0;
      _userName = '';
      _userPhone = '';
      _myBookings = [];
      _messages = [];
      _leads = [];
      _agenda = [];
      _setBusy(false);
    }
  }

  // ---------------- Discovery & Parent APIs ----------------
  Future<void> loadCategories() async {
    try {
      final res = await api.getCategories();
      final list = res['categories'] as List<dynamic>? ?? [];
      _categories = list
          .whereType<Map<String, dynamic>>()
          .map(CategoryModel.fromJson)
          .toList();
      if (_categories.isNotEmpty && _selectedCategory.isEmpty) {
        _selectedCategory = _categories.first.name;
      }
      notifyListeners();
    } catch (e) {
      _lastError = e.toString();
      notifyListeners();
    }
  }

  Future<void> loadTutors({
    String? subject,
    int? categoryId,
    int? maxRate,
    String? gender,
  }) async {
    _setBusy(true);
    try {
      final res = await api.searchTutors(
        subject: subject,
        categoryId: categoryId,
        maxRate: maxRate,
        gender: gender,
      );
      final list = res['tutors'] as List<dynamic>? ?? [];
      _tutors = list
          .whereType<Map<String, dynamic>>()
          .map(TutorModel.fromJson)
          .toList();
    } catch (e) {
      _lastError = e.toString();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> loadTutorDetail(int tutorId) async {
    try {
      final res = await api.getTutorProfile(tutorId);
      final raw = (res['tutor'] ?? res['profile']) as Map<String, dynamic>?;
      if (raw != null) {
        _selectedTutor = TutorModel.fromJson(raw);
        notifyListeners();
      }
    } catch (e) {
      _lastError = e.toString();
    }
  }

  Future<void> bookDemo({
    required TutorModel tutor,
    required String date,
    required String slot,
    String? remarks,
  }) async {
    if (!_isSignedIn || _parentId <= 0) {
      throw const ApiException(
        statusCode: 401,
        message: 'Please sign in first to book a demo',
      );
    }
    _setBusy(true);
    try {
      final res = await api.bookDemo(
        parentId: _parentId,
        tutorId: tutor.numericId,
        date: date,
        slot: slot,
        remarks: remarks,
      );
      final bid = int.tryParse(res['booking_id']?.toString() ?? '');
      if (bid != null) _activeBookingId = bid;
      await loadMyTutors();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> postRequirement({
    required String what,
    required String when,
    required String budget,
    required String note,
  }) async {
    if (!_isSignedIn || _parentId <= 0) {
      throw const ApiException(
        statusCode: 401,
        message: 'Please sign in first to post a requirement',
      );
    }
    _setBusy(true);
    try {
      _reqWhat = what;
      _reqWhen = when;
      _reqBudget = budget;
      _reqNote = note;
      final cleanBudget =
          budget.replaceAll('₹', '').replaceAll('–', '-').trim();
      final res = await api.postRequirement(
        parentId: _parentId,
        subjectClass: what,
        timing: when,
        budget: cleanBudget,
        remarks: note,
      );
      final rid = int.tryParse(res['requirement_id']?.toString() ?? '');
      if (rid != null) _activeRequirementId = rid;
      await loadAuctionBids();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> loadAuctionBids({String sort = 'best'}) async {
    if (_activeRequirementId <= 0) return;
    _setBusy(true);
    try {
      final res = await api.getAuctionBids(_activeRequirementId, sort: sort);
      final stats = res['stats'] as Map<String, dynamic>?;
      if (stats != null) {
        _auctionBidsCount =
            int.tryParse(stats['bids_count']?.toString() ?? '') ?? 0;
        _auctionAvgBid =
            int.tryParse(stats['avg_bid']?.toString() ?? '') ?? 0;
        _auctionNotifiedCount =
            int.tryParse(stats['notified_count']?.toString() ?? '') ?? 10;
        _auctionBatchCountdownMin =
            int.tryParse(stats['batch_countdown_min']?.toString() ?? '') ?? 38;
      }
      final list = res['bids'] as List<dynamic>? ?? [];
      _auctionBids = list
          .whereType<Map<String, dynamic>>()
          .map(RequirementBid.fromJson)
          .toList();
    } catch (e) {
      _lastError = e.toString();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> loadMyTutors() async {
    if (_parentId <= 0) return;
    _setBusy(true);
    try {
      final res = await api.getMyTutors(_parentId);
      final bookings = res['bookings'] as List<dynamic>? ?? [];
      _myBookings = bookings.whereType<Map<String, dynamic>>().toList();
      if (_myBookings.isNotEmpty) {
        final bid = int.tryParse(_myBookings.first['booking_id']?.toString() ?? '');
        if (bid != null) _activeBookingId = bid;
      }
    } catch (e) {
      _lastError = e.toString();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> rescheduleBooking({
    required int bookingId,
    required String newDate,
    required String newSlot,
  }) async {
    _setBusy(true);
    try {
      await api.rescheduleBooking(
        bookingId: bookingId,
        newDate: newDate,
        newSlot: newSlot,
      );
      await loadMyTutors();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> cancelBooking(int bookingId) async {
    _setBusy(true);
    try {
      await api.cancelBooking(bookingId);
      await loadMyTutors();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> markSessionPresent(
    int rating, {
    int? bookingId,
    List<String>? tags,
    String attendance = 'present',
  }) async {
    final targetId = bookingId ?? _activeBookingId;
    if (targetId <= 0) {
      throw const ApiException(
        statusCode: 400,
        message: 'No active booking found to rate',
      );
    }
    _setBusy(true);
    try {
      await api.rateBooking(
        bookingId: targetId,
        attendance: attendance,
        rating: attendance == 'present' ? rating : null,
        tags: tags,
      );
      _sessionMarkedPresent = attendance == 'present';
      _lastRating = rating;
      await loadMyTutors();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> loadParentProfile() async {
    if (_parentId <= 0) return;
    try {
      final res = await api.getParentProfile(_parentId);
      final p = res['profile'] as Map<String, dynamic>?;
      if (p != null) {
        final name = p['name']?.toString();
        final loc = p['location']?.toString();
        final phone = p['phone']?.toString();
        if (name != null && name.isNotEmpty) _userName = name;
        if (loc != null && loc.isNotEmpty) _location = loc;
        if (phone != null && phone.isNotEmpty) _userPhone = phone;
        _classPref = (p['class_pref'] ?? _classPref).toString();
        _boardPref = (p['board_pref'] ?? _boardPref).toString();
        _reqBudget = (p['budget_pref'] ?? _reqBudget).toString();
        notifyListeners();
      }
    } catch (e) {
      _lastError = e.toString();
    }
  }

  Future<void> updateParentProfile({
    required String name,
    required String location,
    required String classPref,
    required String boardPref,
    required String budgetPref,
  }) async {
    if (_parentId <= 0) return;
    _setBusy(true);
    try {
      await api.updateParentProfile(
        parentId: _parentId,
        name: name,
        location: location,
        classPref: classPref,
        boardPref: boardPref,
        budgetPref: budgetPref,
      );
      _userName = name;
      _location = location;
      _classPref = classPref;
      _boardPref = boardPref;
      _reqBudget = budgetPref;
      notifyListeners();
    } finally {
      _setBusy(false);
    }
  }

  // ---------------- Chat APIs ----------------
  Future<void> loadChatHistory() async {
    if (_parentId <= 0 && _tutorId <= 0) return;
    _setBusy(true);
    try {
      final res = await api.getChatHistory(
        parentId: _parentId > 0 ? _parentId : 1,
        tutorId: _tutorId > 0 ? _tutorId : (_selectedTutor?.numericId ?? 101),
      );
      final list = res['messages'] as List<dynamic>? ?? [];
      final currentType = _role == UserRole.tutor ? 'tutor' : 'parent';
      _messages = list
          .whereType<Map<String, dynamic>>()
          .map((m) => ChatMessage.fromJson(m, currentUserType: currentType))
          .toList();
    } catch (e) {
      _lastError = e.toString();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> sendMessage(String text) async {
    final trimmed = text.trim();
    if (trimmed.isEmpty) return;
    final isTutor = _role == UserRole.tutor;
    final senderId = isTutor ? _tutorId : _parentId;
    final receiverId =
        isTutor ? (_parentId > 0 ? _parentId : 1) : (_selectedTutor?.numericId ?? 101);

    await api.sendChatMessage(
      senderType: isTutor ? 'tutor' : 'parent',
      senderId: senderId,
      receiverType: isTutor ? 'parent' : 'tutor',
      receiverId: receiverId,
      message: trimmed,
    );
    _messages.add(
      ChatMessage(
        id: 'm_${DateTime.now().millisecondsSinceEpoch}',
        text: trimmed,
        timeLabel: 'Now',
        isOutgoing: true,
      ),
    );
    notifyListeners();
  }

  // ---------------- Tutor APIs ----------------
  Future<void> loadTutorChecklist() async {
    if (_tutorId <= 0) return;
    _setBusy(true);
    try {
      final res = await api.getTutorChecklist(_tutorId);
      final pct = int.tryParse(res['progress_percent']?.toString() ?? '');
      if (pct != null) _apiChecklistPercent = pct;
      final list = res['checklist'] as List<dynamic>? ?? [];
      for (final item in list.whereType<Map<String, dynamic>>()) {
        final key = item['key']?.toString();
        final done = item['done'] == true;
        if (key == 'profile_setup') _basicsDone = done;
        if (key == 'subjects_setup') _subjectsDone = done;
        if (key == 'availability_setup') _availabilityDone = done;
        if (key == 'id_verified') _agreementDone = done;
      }
    } catch (e) {
      _lastError = e.toString();
    } finally {
      _setBusy(false);
    }
  }

  void toggleSubject(String s) {
    if (_selectedSubjects.contains(s)) {
      _selectedSubjects.remove(s);
    } else {
      _selectedSubjects.add(s);
    }
    _subjectsDone = _selectedSubjects.isNotEmpty;
    notifyListeners();
  }

  void clearSubjects() {
    _selectedSubjects.clear();
    _subjectsDone = false;
    notifyListeners();
  }

  void toggleClassLevel(String c) {
    if (_selectedClasses.contains(c)) {
      _selectedClasses.remove(c);
    } else {
      _selectedClasses.add(c);
    }
    notifyListeners();
  }

  void toggleBoard(String b) {
    if (_selectedBoards.contains(b)) {
      _selectedBoards.remove(b);
    } else {
      _selectedBoards.add(b);
    }
    notifyListeners();
  }

  Future<void> saveTutorSubjects() async {
    _setBusy(true);
    try {
      await api.updateTutorSubjects(
        tutorId: _tutorId,
        subjects: _selectedSubjects.toList(),
        classes: _selectedClasses.toList(),
        boards: _selectedBoards.toList(),
      );
      _subjectsDone = _selectedSubjects.isNotEmpty;
      await loadTutorChecklist();
    } finally {
      _setBusy(false);
    }
  }

  void toggleAvailabilityCell(int row, int col) {
    _availabilityGrid[row][col] = !_availabilityGrid[row][col];
    _availabilityDone = true;
    notifyListeners();
  }

  void applyAvailabilityPreset(String preset) {
    _availabilityPreset = preset;
    for (var r = 0; r < _availabilityGrid.length; r++) {
      for (var c = 0; c < _availabilityGrid[r].length; c++) {
        if (preset == 'Evenings') {
          _availabilityGrid[r][c] = c < 5;
        } else if (preset == 'Weekends') {
          _availabilityGrid[r][c] = c >= 5;
        } else if (preset == 'Mornings') {
          _availabilityGrid[r][c] = r == 0;
        } else {
          _availabilityGrid[r][c] = false;
        }
      }
    }
    _availabilityDone = preset != 'Clear';
    notifyListeners();
  }

  void setTravelRadius(int km) {
    _travelRadiusKm = km;
    _availabilityDone = true;
    notifyListeners();
  }

  Future<void> saveTutorAvailability() async {
    _setBusy(true);
    try {
      await api.updateTutorAvailability(
        tutorId: _tutorId,
        availableSlots: '$_availabilityPreset: 5pm-8pm',
        radiusKm: _travelRadiusKm,
        hourlyRate: 450,
      );
      _availabilityDone = true;
      await loadTutorChecklist();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> completeAgreement() async {
    _setBusy(true);
    try {
      await api.acceptAgreement();
      _agreementDone = true;
      await loadTutorChecklist();
    } finally {
      _setBusy(false);
    }
  }

  void goLiveAsTutor() {
    _tutorIsLive = true;
    notifyListeners();
    loadTutorLeads();
  }

  Future<void> loadTutorLeads() async {
    if (_tutorId <= 0) return;
    _setBusy(true);
    try {
      final res = await api.getMatchingLeads(_tutorId);
      final list = res['leads'] as List<dynamic>? ?? [];
      _leads = list
          .whereType<Map<String, dynamic>>()
          .map(TutorLead.fromJson)
          .toList();
    } catch (e) {
      _lastError = e.toString();
    } finally {
      _setBusy(false);
    }
  }

  void selectLead(TutorLead lead) {
    _selectedLead = lead;
    notifyListeners();
  }

  Future<void> placeBidOnLead(String leadId, int amount) async {
    _setBusy(true);
    try {
      await api.submitBid(
        requirementId: int.tryParse(leadId) ?? 1,
        tutorId: _tutorId,
        bidAmount: amount,
        pitch: 'Experienced tutor, results guaranteed.',
      );
      final idx = _leads.indexWhere((l) => l.id == leadId);
      if (idx != -1) {
        _leads[idx] = _leads[idx].copyWith(isBidPlaced: true);
        notifyListeners();
      }
    } finally {
      _setBusy(false);
    }
  }

  Future<void> toggleSkipLead(String leadId, bool skip) async {
    _setBusy(true);
    try {
      await api.skipLead(int.tryParse(leadId) ?? 1, undo: !skip);
      final idx = _leads.indexWhere((l) => l.id == leadId);
      if (idx != -1) {
        _leads[idx] = _leads[idx].copyWith(isSkipped: skip);
        notifyListeners();
      }
    } finally {
      _setBusy(false);
    }
  }

  Future<void> loadTutorAgenda() async {
    if (_tutorId <= 0) return;
    _setBusy(true);
    try {
      final res = await api.getTutorAgenda(_tutorId);
      final list = res['agenda'] as List<dynamic>? ?? [];
      _agenda = list
          .whereType<Map<String, dynamic>>()
          .map(TutorAgendaItem.fromJson)
          .toList();
    } catch (e) {
      _lastError = e.toString();
    } finally {
      _setBusy(false);
    }
  }

  Future<void> markAgendaDemoDone(String agendaId) async {
    _setBusy(true);
    try {
      await api.completeBooking(int.tryParse(agendaId) ?? 1);
      final idx = _agenda.indexWhere((a) => a.id == agendaId);
      if (idx != -1) {
        _agenda[idx] = _agenda[idx].copyWith(isCompleted: true);
        notifyListeners();
      }
    } finally {
      _setBusy(false);
    }
  }

  Future<void> loadTutorOwnProfile() async {
    if (_tutorId <= 0) return;
    try {
      final res = await api.getTutorOwnProfile(_tutorId);
      final p = (res['profile'] ?? res['tutor']) as Map<String, dynamic>?;
      if (p != null) {
        final name = p['name']?.toString();
        if (name != null && name.isNotEmpty) _userName = name;
        _tutorHourlyRate =
            int.tryParse(p['hourly_rate']?.toString() ?? '') ?? _tutorHourlyRate;
        _tutorAddress =
            (p['physical_address'] ?? p['area_name'] ?? _tutorAddress).toString();
        _tutorBio = (p['about_tutor'] ?? p['about'] ?? _tutorBio).toString();
        _tutorRating =
            double.tryParse(p['rating']?.toString() ?? '') ?? _tutorRating;
        final stats = p['stats'] as Map<String, dynamic>?;
        _tutorStudentsCount = int.tryParse(
                (stats?['active_students'] ?? p['student_taught'])?.toString() ??
                    '') ??
            _tutorStudentsCount;
        _tutorHireRate = int.tryParse(
                (stats?['hire_rate'] ?? p['hire_rate'])
                        ?.toString()
                        .replaceAll('%', '') ??
                    '') ??
            _tutorHireRate;
        _tutorAttendance = int.tryParse(
                (stats?['attendance'] ?? p['attendance_percent'])
                        ?.toString()
                        .replaceAll('%', '') ??
                    '') ??
            _tutorAttendance;
        notifyListeners();
      }
    } catch (e) {
      _lastError = e.toString();
    }
  }

  Future<void> updateTutorProfile({
    required String name,
    required int hourlyRate,
    required String physicalAddress,
    required String aboutTutor,
  }) async {
    if (_tutorId <= 0) return;
    _setBusy(true);
    try {
      await api.updateTutorProfile(
        tutorId: _tutorId,
        name: name,
        hourlyRate: hourlyRate,
        physicalAddress: physicalAddress,
        aboutTutor: aboutTutor,
      );
      _userName = name;
      _tutorHourlyRate = hourlyRate;
      _tutorAddress = physicalAddress;
      _tutorBio = aboutTutor;
      notifyListeners();
    } finally {
      _setBusy(false);
    }
  }

  List<TutorModel> get filteredTutors {
    return _tutors.where((t) {
      switch (_selectedResultsFilter) {
        case '≤ 3 km':
          return t.distanceKm <= 3.0;
        case '★ 4.5+':
          return t.rating >= 4.5;
        case '≤ ₹500':
          return t.hourlyRate <= 500;
        case 'Female':
          return t.isFemale;
        case '8+ yrs':
          return t.educationAndLocation.contains('8') ||
              t.educationAndLocation.contains('9');
        default:
          return true;
      }
    }).toList();
  }
}
