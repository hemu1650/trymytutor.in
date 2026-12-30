import 'package:material_ui/material_ui.dart';
import '../../core/theme/app_theme.dart';
import '../../state/app_state.dart';
import '../../widgets/common_widgets.dart';

class ParentChatScreen extends StatefulWidget {
  final AppState state;
  final VoidCallback onBack;

  const ParentChatScreen({
    super.key,
    required this.state,
    required this.onBack,
  });

  @override
  State<ParentChatScreen> createState() => _ParentChatScreenState();
}

class _ParentChatScreenState extends State<ParentChatScreen> {
  final _controller = TextEditingController();

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  Future<void> _send() async {
    final text = _controller.text.trim();
    if (text.isEmpty) return;
    _controller.clear();
    try {
      await widget.state.sendMessage(text);
    } catch (e) {
      if (mounted) showAppToast(context, e.toString());
    }
  }

  @override
  Widget build(BuildContext context) {
    final accent = RoleAccent.forRole(widget.state.role);

    return Scaffold(
      backgroundColor: AppColors.bg,
      body: Column(
        children: [
          Container(
            decoration: const BoxDecoration(
              color: AppColors.backdrop,
              border: Border(bottom: BorderSide(color: AppColors.line)),
            ),
            padding: EdgeInsets.fromLTRB(
              20,
              MediaQuery.of(context).padding.top + 16,
              20,
              36,
            ),
            child: Row(
              children: [
                BackPillButton(onTap: widget.onBack),
                const SizedBox(width: 10),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        widget.state.role == UserRole.tutor
                            ? 'Student Chat'
                            : (widget.state.selectedTutor?.name ?? 'Tutor Chat'),
                        style: AppTheme.headingStyle(fontSize: 18),
                      ),
                      const Text(
                        'Unlocked after demo booking · tap 🔄 to refresh',
                        style: TextStyle(
                          fontSize: 11.5,
                          color: AppColors.mutedLight,
                        ),
                      ),
                    ],
                  ),
                ),
                LocPillButton(
                  label: '🔄',
                  onTap: () => widget.state.loadChatHistory(),
                ),
              ],
            ),
          ),
          Expanded(
            child: Transform.translate(
              offset: const Offset(0, -20),
              child: Container(
                decoration: const BoxDecoration(
                  color: AppColors.bg,
                  borderRadius: BorderRadius.vertical(top: Radius.circular(26)),
                ),
                child: ListView.separated(
                  padding: const EdgeInsets.fromLTRB(18, 18, 18, 12),
                  itemCount: widget.state.messages.length,
                  separatorBuilder: (_, _) => const SizedBox(height: 8),
                  itemBuilder: (_, i) {
                    final m = widget.state.messages[i];
                    return Align(
                      alignment: m.isOutgoing
                          ? Alignment.centerRight
                          : Alignment.centerLeft,
                      child: Container(
                        constraints: BoxConstraints(
                          maxWidth: MediaQuery.of(context).size.width * 0.78,
                        ),
                        padding: const EdgeInsets.symmetric(
                          horizontal: 14,
                          vertical: 11,
                        ),
                        decoration: BoxDecoration(
                          color: m.isOutgoing
                              ? accent.primary
                              : (m.isAttachment
                                  ? accent.tint
                                  : AppColors.card),
                          border: m.isOutgoing
                              ? null
                              : Border.all(color: AppColors.line),
                          borderRadius: BorderRadius.only(
                            topLeft: const Radius.circular(18),
                            topRight: const Radius.circular(18),
                            bottomLeft: Radius.circular(m.isOutgoing ? 18 : 5),
                            bottomRight: Radius.circular(m.isOutgoing ? 5 : 18),
                          ),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(
                              m.text,
                              style: TextStyle(
                                fontSize: 13.5,
                                height: 1.4,
                                color: m.isOutgoing
                                    ? Colors.white
                                    : AppColors.text,
                              ),
                            ),
                            const SizedBox(height: 3),
                            Text(
                              m.timeLabel,
                              style: TextStyle(
                                fontSize: 10,
                                color: (m.isOutgoing
                                        ? Colors.white
                                        : AppColors.text)
                                    .withValues(alpha: 0.65),
                              ),
                            ),
                          ],
                        ),
                      ),
                    );
                  },
                ),
              ),
            ),
          ),
          Container(
            decoration: const BoxDecoration(
              color: AppColors.card,
              border: Border(top: BorderSide(color: AppColors.line)),
            ),
            padding: EdgeInsets.fromLTRB(
              16,
              10,
              16,
              MediaQuery.of(context).padding.bottom + 12,
            ),
            child: Row(
              children: [
                Expanded(
                  child: TextField(
                    controller: _controller,
                    onSubmitted: (_) => _send(),
                    decoration: InputDecoration(
                      hintText: 'Message…',
                      contentPadding: const EdgeInsets.symmetric(
                        horizontal: 16,
                        vertical: 11,
                      ),
                      border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(999),
                        borderSide: const BorderSide(
                          color: AppColors.line,
                          width: 1.5,
                        ),
                      ),
                      enabledBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(999),
                        borderSide: const BorderSide(
                          color: AppColors.line,
                          width: 1.5,
                        ),
                      ),
                    ),
                  ),
                ),
                const SizedBox(width: 8),
                InkWell(
                  onTap: _send,
                  borderRadius: BorderRadius.circular(22),
                  child: Container(
                    width: 44,
                    height: 44,
                    decoration: BoxDecoration(
                      shape: BoxShape.circle,
                      color: accent.primary,
                    ),
                    alignment: Alignment.center,
                    child: const Icon(
                      Icons.send_rounded,
                      color: Colors.white,
                      size: 18,
                    ),
                  ),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }
}
