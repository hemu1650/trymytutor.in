import 'dart:convert';
import 'package:http/http.dart' as http;

/// HTTP client configured for https://trymytutor.in/mobileapp with automatic
/// access-token attachment and single-retry refresh on 401 `token_expired`.
class ApiClient {
  ApiClient({
    this.baseUrl = 'https://trymytutor.in/mobileapp',
    http.Client? httpClient,
  }) : _client = httpClient ?? http.Client();

  String baseUrl;
  String? _accessToken;
  String? _refreshToken;
  final http.Client _client;
  bool _isRefreshing = false;

  void setTokens({String? accessToken, String? refreshToken}) {
    _accessToken = accessToken;
    if (refreshToken != null) {
      _refreshToken = refreshToken;
    }
  }

  void clearTokens() {
    _accessToken = null;
    _refreshToken = null;
  }

  String? get accessToken => _accessToken;
  bool get isAuthenticated => _accessToken != null && _accessToken!.isNotEmpty;

  Map<String, String> get _headers => {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        if (_accessToken != null && _accessToken!.isNotEmpty)
          'Authorization': 'Bearer $_accessToken',
      };

  Uri _buildUri(String path, [Map<String, dynamic>? queryParams]) {
    final base = Uri.parse('$baseUrl$path');
    if (queryParams == null || queryParams.isEmpty) return base;
    final filtered = <String, String>{};
    queryParams.forEach((k, v) {
      if (v != null && v.toString().isNotEmpty) {
        filtered[k] = v.toString();
      }
    });
    return base.replace(queryParameters: filtered);
  }

  Future<Map<String, dynamic>> get(
    String path, {
    Map<String, dynamic>? query,
  }) async {
    return _sendWithRetry(
      () => _client
          .get(_buildUri(path, query), headers: _headers)
          .timeout(const Duration(seconds: 15)),
    );
  }

  Future<Map<String, dynamic>> post(
    String path, {
    Map<String, dynamic>? body,
  }) async {
    return _sendWithRetry(
      () => _client
          .post(
            _buildUri(path),
            headers: _headers,
            body: body != null ? jsonEncode(body) : null,
          )
          .timeout(const Duration(seconds: 15)),
    );
  }

  Future<Map<String, dynamic>> put(
    String path, {
    Map<String, dynamic>? body,
  }) async {
    return _sendWithRetry(
      () => _client
          .put(
            _buildUri(path),
            headers: _headers,
            body: body != null ? jsonEncode(body) : null,
          )
          .timeout(const Duration(seconds: 15)),
    );
  }

  Future<Map<String, dynamic>> delete(String path) async {
    return _sendWithRetry(
      () => _client
          .delete(_buildUri(path), headers: _headers)
          .timeout(const Duration(seconds: 15)),
    );
  }

  Future<Map<String, dynamic>> _sendWithRetry(
    Future<http.Response> Function() requestFn,
  ) async {
    var response = await requestFn();
    if (response.statusCode == 401 &&
        !_isRefreshing &&
        _refreshToken != null &&
        _refreshToken!.isNotEmpty) {
      final refreshed = await _tryRefresh();
      if (refreshed) {
        response = await requestFn();
      }
    }
    return _decodeResponse(response);
  }

  Future<bool> _tryRefresh() async {
    _isRefreshing = true;
    try {
      final res = await _client
          .post(
            _buildUri('/api/v1/auth/refresh'),
            headers: const {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
            },
            body: jsonEncode({'refresh_token': _refreshToken}),
          )
          .timeout(const Duration(seconds: 10));
      if (res.statusCode >= 200 && res.statusCode < 300) {
        final data = jsonDecode(res.body);
        if (data is Map<String, dynamic> && data['success'] == true) {
          _accessToken =
              (data['access_token'] ?? data['token'])?.toString();
          _refreshToken =
              data['refresh_token']?.toString() ?? _refreshToken;
          return _accessToken != null && _accessToken!.isNotEmpty;
        }
      }
      return false;
    } catch (_) {
      return false;
    } finally {
      _isRefreshing = false;
    }
  }

  Map<String, dynamic> _decodeResponse(http.Response response) {
    dynamic decoded;
    try {
      decoded = response.body.isNotEmpty
          ? jsonDecode(response.body)
          : <String, dynamic>{};
    } catch (_) {
      throw ApiException(
        statusCode: response.statusCode,
        message: 'Invalid server response (${response.statusCode})',
      );
    }

    if (response.statusCode >= 200 && response.statusCode < 300) {
      if (decoded is Map<String, dynamic>) {
        if (decoded['success'] == false) {
          throw ApiException(
            statusCode: response.statusCode,
            message: (decoded['error'] ??
                    decoded['message'] ??
                    'Request failed')
                .toString(),
          );
        }
        return decoded;
      }
      return {'data': decoded};
    }

    final msg = decoded is Map<String, dynamic>
        ? (decoded['error'] ?? decoded['message'] ?? 'Request failed')
            .toString()
        : 'Request failed (${response.statusCode})';
    throw ApiException(statusCode: response.statusCode, message: msg);
  }
}

class ApiException implements Exception {
  final int statusCode;
  final String message;

  const ApiException({required this.statusCode, required this.message});

  @override
  String toString() => message;
}
