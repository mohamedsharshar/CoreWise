/* CoreWise chat widget
   Usage:
   <script src="/js/corewise-chat-widget.js"></script>
   <script>
     CorewiseChat.init();
     CorewiseChat.init({ container: '#corewise-chat', embedded: true });
   </script>
*/
(function (window, document) {
  function createEl(tag, attrs) {
    var el = document.createElement(tag);
    if (attrs) {
      Object.keys(attrs).forEach(function (key) {
        el.setAttribute(key, attrs[key]);
      });
    }
    return el;
  }

  function getText(response) {
    if (!response) return 'حدث خطأ أثناء جلب الرد.';
    if (typeof response.answer === 'string' && response.answer.trim()) return response.answer;
    if (typeof response.message === 'string' && response.message.trim()) return response.message;
    if (typeof response.output === 'string' && response.output.trim()) return response.output;
    if (typeof response.text === 'string' && response.text.trim()) return response.text;
    return 'تم استلام رسالتك بنجاح.';
  }

  function getOrCreateSessionId() {
    var storageKey = 'corewise_chat_session_id';
    try {
      var existing = window.localStorage.getItem(storageKey);
      if (existing) return existing;

      var created = 'corewise-' + Date.now() + '-' + Math.random().toString(16).slice(2);
      window.localStorage.setItem(storageKey, created);
      return created;
    } catch (error) {
      window.CorewiseChatFallbackSessionId = window.CorewiseChatFallbackSessionId || ('corewise-' + Date.now() + '-' + Math.random().toString(16).slice(2));
      return window.CorewiseChatFallbackSessionId;
    }
  }

  function createMessenger(options) {
    var root = createEl('div', { class: 'cw-root' });
    var header = createEl('div', { class: 'cw-header' });
    var titleWrap = createEl('div', { class: 'cw-title-wrap' });
    var title = createEl('strong', { class: 'cw-title' });
    title.textContent = options.title || 'Core Wise Support';
    var subtitle = createEl('span', { class: 'cw-subtitle' });
    subtitle.textContent = options.subtitle || 'Ask about Core Wise HR platform';

    titleWrap.appendChild(title);
    titleWrap.appendChild(subtitle);

    var closeBtn = createEl('button', { type: 'button', class: 'cw-close', 'aria-label': 'Close chat' });
    closeBtn.innerHTML = '&times;';
    if (options.hideClose) {
      closeBtn.style.display = 'none';
    }

    header.appendChild(titleWrap);
    header.appendChild(closeBtn);

    var messages = createEl('div', { class: 'cw-messages', 'aria-live': 'polite' });
    var form = createEl('form', { class: 'cw-form' });
    var input = createEl('input', {
      type: 'text',
      class: 'cw-input',
      placeholder: options.placeholder || 'أكتب سؤالك عن CoreWise...'
    });
    var send = createEl('button', { type: 'submit', class: 'cw-send' });
    send.textContent = options.sendLabel || 'Send';

    form.appendChild(input);
    form.appendChild(send);

    root.appendChild(header);
    root.appendChild(messages);
    root.appendChild(form);

    function appendMessage(kind, text) {
      var el = createEl('div', { class: 'cw-msg cw-' + kind });
      el.textContent = text;
      messages.appendChild(el);
      messages.scrollTop = messages.scrollHeight;
    }

    function postMessage(text) {
      var payload = {
        message: text,
        sessionId: options.sessionId || getOrCreateSessionId()
      };
      var headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      };

      if (options.integrationKey) {
        headers['X-CHAT-KEY'] = options.integrationKey;
      }

      return fetch(options.endpoint || '/api/corewise-chat', {
        method: 'POST',
        headers: headers,
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      }).then(function (response) {
        return response.json().then(function (data) {
          return response.ok ? data : Promise.reject(data);
        });
      });
    }

    function openWelcome() {
      if (!options.welcomeMessage) return;
      appendMessage('bot', options.welcomeMessage);
    }

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      var text = input.value.trim();
      if (!text) return;

      appendMessage('you', text);
      input.value = '';

      postMessage(text)
        .then(function (response) {
          appendMessage('bot', getText(response));
        })
        .catch(function () {
          appendMessage('bot', options.errorMessage || 'خطأ في الاتصال حالياً. حاول مرة تانية.');
        });
    });

    closeBtn.addEventListener('click', function () {
      if (typeof options.onClose === 'function') {
        options.onClose();
      }
    });

    openWelcome();

    return {
      root: root,
      appendMessage: appendMessage,
      focusInput: function () {
        input.focus();
      }
    };
  }

  function injectStyles() {
    if (document.getElementById('corewise-chat-widget-styles')) return;

    var style = createEl('style', { id: 'corewise-chat-widget-styles' });
    style.textContent = [
      '.cw-launcher { position: fixed !important; right: 24px !important; bottom: 24px !important; z-index: 2147483647 !important; }',
      '.cw-launcher-btn { width: 62px; height: 62px; border: 0; border-radius: 50%; background: linear-gradient(135deg, #0f8ea0 0%, #0a6f7c 100%); color: #fff; box-shadow: 0 16px 40px rgba(10, 111, 124, 0.35); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; font-size: 1.35rem; transition: transform 0.2s; }',
      '.cw-launcher-btn:hover { transform: scale(1.08); }',
      '.cw-panel { position: fixed !important; right: 24px !important; bottom: 96px !important; width: min(380px, calc(100vw - 32px)); height: min(560px, calc(100vh - 128px)); background: #ffffff; border-radius: 24px; box-shadow: 0 22px 70px rgba(15, 41, 48, 0.25); overflow: hidden; z-index: 2147483647 !important; display: none; flex-direction: column; border: 1px solid rgba(12, 111, 124, 0.12); }',
      '.cw-panel.is-open { display: flex; }',
      '.cw-root { display: flex; flex-direction: column; height: 100%; background: linear-gradient(180deg, #f8fcfd 0%, #edf8fa 100%); }',
      '.cw-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 16px 18px; background: linear-gradient(135deg, #0f8ea0 0%, #0a6f7c 100%); color: #fff; }',
      '.cw-title-wrap { display: flex; flex-direction: column; gap: 4px; }',
      '.cw-title { font-size: 1rem; line-height: 1.2; }',
      '.cw-subtitle { font-size: 0.82rem; opacity: 0.92; }',
      '.cw-close { border: 0; background: rgba(255,255,255,0.14); color: #fff; width: 34px; height: 34px; border-radius: 10px; font-size: 1.25rem; line-height: 1; cursor: pointer; }',
      '.cw-messages { flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 10px; }',
      '.cw-msg { max-width: 85%; padding: 11px 13px; border-radius: 16px; font-size: 0.93rem; line-height: 1.6; white-space: pre-wrap; word-break: break-word; }',
      '.cw-bot { background: #ffffff; color: #12434b; border: 1px solid rgba(12, 111, 124, 0.12); border-top-left-radius: 6px; align-self: flex-start; }',
      '.cw-you { background: linear-gradient(135deg, #0f8ea0 0%, #0a6f7c 100%); color: #fff; border-top-right-radius: 6px; align-self: flex-end; }',
      '.cw-form { display: flex; gap: 10px; padding: 14px 16px 16px; border-top: 1px solid rgba(12, 111, 124, 0.08); background: #fff; }',
      '.cw-input { flex: 1; border: 1px solid #cbe4e8; border-radius: 14px; padding: 12px 14px; font: inherit; outline: none; background: #fbfefe; }',
      '.cw-input:focus { border-color: #0f8ea0; box-shadow: 0 0 0 3px rgba(15, 142, 160, 0.12); }',
      '.cw-send { border: 0; border-radius: 14px; padding: 0 16px; background: #0f8ea0; color: #fff; font-weight: 700; cursor: pointer; }',
      '.cw-embedded { position: relative; height: 100%; }',
      '.cw-embedded .cw-root { position: relative; width: 100%; height: 100%; border-radius: 24px; box-shadow: 0 22px 70px rgba(15, 41, 48, 0.10); overflow: hidden; border: 1px solid rgba(12, 111, 124, 0.10); }',
      '.cw-embedded .cw-close { display: none; }',
      '.cw-embedded .cw-messages { min-height: 300px; }',
      '@media (max-width: 640px) { .cw-panel { right: 12px; left: 12px; bottom: 84px; width: auto; height: min(72vh, 560px); } .cw-launcher { right: 14px; bottom: 14px; } }'
    ].join('\n');

    document.head.appendChild(style);
  }

  function mountEmbedded(container, options) {
    var messenger = createMessenger(options);
    container.classList.add('cw-embedded');
    container.innerHTML = '';
    container.appendChild(messenger.root);
    return messenger;
  }

  function mountFloating(options) {
    var launcher = createEl('div', { class: 'cw-launcher' });
    var button = createEl('button', {
      type: 'button',
      class: 'cw-launcher-btn',
      'aria-label': options.launcherLabel || 'Open support chat'
    });
    button.innerHTML = '<i class="fa-solid fa-comments"></i>';
    var panel = createEl('div', { class: 'cw-panel', 'aria-hidden': 'true' });
    var messenger = createMessenger({
      endpoint: options.endpoint,
      integrationKey: options.integrationKey,
      sessionId: options.sessionId,
      title: options.title,
      subtitle: options.subtitle,
      placeholder: options.placeholder,
      sendLabel: options.sendLabel,
      welcomeMessage: options.welcomeMessage,
      errorMessage: options.errorMessage,
      onClose: closePanel
    });

    panel.appendChild(messenger.root);
    launcher.appendChild(button);
    document.body.appendChild(launcher);
    document.body.appendChild(panel);

    function openPanel() {
      panel.classList.add('is-open');
      panel.setAttribute('aria-hidden', 'false');
      button.setAttribute('aria-expanded', 'true');
      messenger.focusInput();
    }

    function closePanel() {
      panel.classList.remove('is-open');
      panel.setAttribute('aria-hidden', 'true');
      button.setAttribute('aria-expanded', 'false');
    }

    button.addEventListener('click', function () {
      if (panel.classList.contains('is-open')) {
        closePanel();
        return;
      }

      openPanel();
    });

    return {
      open: openPanel,
      close: closePanel,
      appendMessage: messenger.appendMessage
    };
  }

  function CorewiseChat() {}

  CorewiseChat.init = function (opts) {
    opts = opts || {};
    injectStyles();

    var container = opts.container ? document.querySelector(opts.container) : null;
    opts.sessionId = opts.sessionId || getOrCreateSessionId();

    if (container) {
      return mountEmbedded(container, opts);
    }

    return mountFloating(opts);
  };

  window.CorewiseChat = CorewiseChat;
})(window, document);
