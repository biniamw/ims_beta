<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
  <title>Store Material Issue</title>
  <script src="{{ asset('app-assets/vendors/js/jquery/jquery.min.js') }}"></script>
  <style>
    * { box-sizing: border-box; }
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      width: 100%;
      overflow: hidden;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background: #10121a;
      color: #fff;
      user-select: none;
      -webkit-user-select: none;
    }

    #kiosk-device-label {
      position: fixed;
      bottom: .5rem;
      right: .75rem;
      font-size: .75rem;
      color: rgba(255, 255, 255, .35);
      z-index: 50;
    }

    /* Idle slideshow */
    #kiosk-slideshow {
      position: fixed;
      inset: 0;
      background: #10121a;
    }

    #kiosk-slideshow img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0;
      transition: opacity 1.2s ease-in-out;
    }

    #kiosk-slideshow img.active {
      opacity: 1;
    }

    #kiosk-slideshow-empty {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2rem;
      font-weight: 700;
      letter-spacing: .05em;
      color: rgba(255, 255, 255, .25);
    }

    /* Not configured state */
    #kiosk-not-configured {
      display: none;
      position: fixed;
      inset: 0;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 1rem;
      text-align: center;
      padding: 2rem;
    }

    #kiosk-not-configured h1 { font-size: 1.6rem; margin: 0; }
    #kiosk-not-configured p { color: rgba(255, 255, 255, .6); max-width: 480px; }

    #kiosk-device-disabled {
      display: none;
      position: fixed;
      inset: 0;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 1rem;
      text-align: center;
      background: #3a0d0d;
      padding: 2rem;
    }

    /* Pending request card */
    #kiosk-pending-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(10, 12, 20, .92);
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 2rem;
      gap: 1rem;
    }

    /* Stage tabs — "To Issue" (store officer's queue) vs "To Receive"
       (waiting on the therapist's own confirmation). Sits above #kiosk-card
       so it stays reachable regardless of which queue's card is showing. */
    .kiosk-stage-tabs {
      display: flex;
      gap: .6rem;
    }

    .kiosk-stage-tab {
      border: 0;
      background: #2c3044;
      color: rgba(255, 255, 255, .7);
      font-weight: 700;
      font-size: .95rem;
      padding: .6rem 1.1rem;
      border-radius: 999px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: .5rem;
    }

    .kiosk-stage-tab.active {
      background: #00cfe8;
      color: #10121a;
    }

    .kiosk-stage-tab-badge {
      background: rgba(0, 0, 0, .25);
      border-radius: 999px;
      padding: .1rem .5rem;
      font-size: .8rem;
    }

    .kiosk-stage-tab.active .kiosk-stage-tab-badge {
      background: rgba(0, 0, 0, .15);
    }

    #kiosk-card {
      background: #1b1e2b;
      border-radius: 24px;
      width: 100%;
      max-width: 720px;
      padding: 2.25rem 2.5rem;
      box-shadow: 0 20px 60px rgba(0, 0, 0, .5);
    }

    .kiosk-card-header {
      display: flex;
      align-items: center;
      gap: 1.1rem;
      margin-bottom: 1.5rem;
    }

    .kiosk-avatar {
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: #00cfe8;
      color: #10121a;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.7rem;
      font-weight: 700;
      flex-shrink: 0;
    }

    .kiosk-card-header h2 {
      margin: 0;
      font-size: 1.5rem;
    }

    .kiosk-card-header .kiosk-sub {
      color: rgba(255, 255, 255, .55);
      font-size: 1rem;
      margin-top: .2rem;
    }

    #kiosk-more-badge {
      margin-left: auto;
      background: #ffc107;
      color: #10121a;
      font-weight: 700;
      font-size: .85rem;
      padding: .3rem .7rem;
      border-radius: 999px;
      display: none;
      flex-shrink: 0;
      align-self: flex-start;
    }

    .kiosk-queue-nav {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: .75rem;
      margin: -.25rem 0 1.1rem;
    }

    .kiosk-nav-btn {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      border: 0;
      background: #2c3044;
      color: #fff;
      font-size: 1.4rem;
      line-height: 1;
      cursor: pointer;
    }

    .kiosk-nav-btn:disabled {
      opacity: .3;
      cursor: default;
    }

    .kiosk-queue-count {
      background: #ffc107;
      color: #10121a;
      font-weight: 700;
      font-size: .95rem;
      padding: .5rem 1rem;
      border-radius: 999px;
      border: 0;
      cursor: pointer;
    }

    .kiosk-queue-modal {
      max-width: 480px;
      text-align: left;
    }

    .kiosk-queue-modal h3 {
      text-align: center;
      margin-bottom: 1rem;
    }

    #kiosk-queue-list {
      max-height: 50vh;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: .6rem;
      margin-bottom: 1.25rem;
    }

    .kiosk-queue-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .75rem;
      background: #2c3044;
      border: 2px solid transparent;
      border-radius: 14px;
      padding: .9rem 1.1rem;
      cursor: pointer;
      text-align: left;
    }

    .kiosk-queue-item.active {
      border-color: #00cfe8;
    }

    .kiosk-queue-item-name {
      font-weight: 700;
      font-size: 1.05rem;
    }

    .kiosk-queue-item-sub {
      color: rgba(255, 255, 255, .55);
      font-size: .85rem;
      margin-top: .15rem;
    }

    .kiosk-queue-item-count {
      background: #10121a;
      color: #fff;
      font-size: .8rem;
      font-weight: 700;
      padding: .3rem .6rem;
      border-radius: 999px;
      flex-shrink: 0;
    }

    .kiosk-meta-row {
      display: flex;
      gap: 1.5rem;
      margin-bottom: 1.25rem;
      font-size: 1rem;
      color: rgba(255, 255, 255, .7);
    }

    .kiosk-meta-row strong { color: #fff; }

    #kiosk-items {
      list-style: none;
      margin: 0 0 1.75rem;
      padding: 0;
      max-height: 34vh;
      overflow-y: auto;
    }

    #kiosk-items li {
      display: flex;
      justify-content: space-between;
      font-size: 1.3rem;
      padding: .65rem 0;
      border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    #kiosk-items li span:last-child {
      font-weight: 700;
      color: #00cfe8;
    }

    /* Store officer's editable qty/remove controls — only rendered for
       the "To Issue" stage; the "To Receive" stage keeps the plain
       read-only span:last-child above. */
    .kiosk-item-qty-control {
      display: flex;
      align-items: center;
      gap: .5rem;
    }

    .kiosk-item-qty-input {
      width: 4.5rem;
      font-size: 1.1rem;
      font-weight: 700;
      text-align: right;
      padding: .3rem .4rem;
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, .25);
      background: #2c3044;
      color: #fff;
    }

    .kiosk-item-unit {
      color: rgba(255, 255, 255, .55);
      font-size: .95rem;
      font-weight: 400;
    }

    .kiosk-item-remove-btn {
      width: 2rem;
      height: 2rem;
      border-radius: 50%;
      border: 0;
      background: #ea5455;
      color: #fff;
      font-size: 1.1rem;
      line-height: 1;
      cursor: pointer;
      flex-shrink: 0;
    }

    .kiosk-item-removed {
      opacity: .45;
      text-decoration: line-through;
    }

    .kiosk-actions {
      display: flex;
      gap: 1rem;
    }

    .kiosk-btn {
      flex: 1;
      border: 0;
      border-radius: 16px;
      padding: 1.3rem;
      font-size: 1.25rem;
      font-weight: 700;
      cursor: pointer;
    }

    /* This is a standalone page with no Bootstrap CSS loaded, so plain
       "btn btn-info" classes render unstyled — matching this app's actual
       info accent color (#00cfe8, used throughout for info icons/buttons)
       directly instead. */
    .kiosk-btn-issue { background: #00cfe8; color: #10121a; }
    .kiosk-btn-reject { background: #ea5455; color: #fff; }

    /* Modal shell shared by PIN pad + reason picker */
    .kiosk-modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .75);
      align-items: center;
      justify-content: center;
      z-index: 100;
      padding: 2rem;
    }

    .kiosk-modal {
      background: #1b1e2b;
      border-radius: 24px;
      width: 100%;
      max-width: 420px;
      padding: 2rem;
      text-align: center;
    }

    .kiosk-modal h3 {
      margin: 0 0 .5rem;
      font-size: 1.3rem;
    }

    .kiosk-modal .kiosk-modal-error {
      min-height: 1.4rem;
      color: #ea5455;
      font-weight: 600;
      margin-bottom: .5rem;
    }

    #kiosk-pin-display, #kiosk-history-pin-display {
      font-size: 2.2rem;
      letter-spacing: .5rem;
      margin: 1rem 0;
      min-height: 2.6rem;
      font-weight: 700;
    }

    .kiosk-pinpad {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: .75rem;
      margin-bottom: 1.25rem;
    }

    .kiosk-pinpad button {
      font-size: 1.5rem;
      font-weight: 700;
      padding: 1.1rem 0;
      border-radius: 14px;
      border: 0;
      background: #2c3044;
      color: #fff;
      cursor: pointer;
    }

    .kiosk-pinpad button:active { background: #3a3f59; }

    .kiosk-reason-list {
      display: flex;
      flex-direction: column;
      gap: .75rem;
      margin-bottom: 1rem;
    }

    .kiosk-reason-list button {
      font-size: 1.15rem;
      font-weight: 600;
      padding: 1.1rem;
      border-radius: 14px;
      border: 0;
      background: #2c3044;
      color: #fff;
      cursor: pointer;
    }

    .kiosk-modal-cancel {
      background: transparent;
      border: 1px solid rgba(255, 255, 255, .25);
      color: rgba(255, 255, 255, .75);
      padding: .8rem 1.5rem;
      border-radius: 12px;
      font-size: 1rem;
      cursor: pointer;
    }

    .kiosk-signature-modal {
      max-width: 640px;
    }

    .kiosk-signature-officer-empty {
      display: none;
      color: rgba(255, 255, 255, .55);
      text-align: center;
      margin-bottom: 1rem;
    }

    .kiosk-signature-employee {
      text-align: center;
      color: rgba(255, 255, 255, .6);
      font-size: .95rem;
      margin: -.25rem 0 .75rem;
    }

    .kiosk-signature-pad-wrap {
      position: relative;
      margin: 1rem 0 1.25rem;
      border-radius: 16px;
      overflow: hidden;
      border: 2px solid rgba(255, 255, 255, .15);
    }

    #kiosk-signature-canvas {
      display: block;
      width: 100%;
      height: 260px;
      background: #fff;
      touch-action: none;
      cursor: crosshair;
    }

    .kiosk-signature-hint {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #b8b8b8;
      font-size: 1.1rem;
      pointer-events: none;
    }

    #kiosk-toast {
      position: fixed;
      top: 1.5rem;
      left: 50%;
      transform: translateX(-50%) translateY(-20px);
      background: #28c76f;
      color: #fff;
      padding: .9rem 1.75rem;
      border-radius: 999px;
      font-weight: 700;
      font-size: 1.05rem;
      opacity: 0;
      transition: opacity .25s, transform .25s;
      z-index: 200;
      pointer-events: none;
    }

    #kiosk-toast.show {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }

    #kiosk-toast.error { background: #ea5455; }

    #kiosk-issued-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(10, 12, 20, .97);
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 1.25rem;
      z-index: 150;
      text-align: center;
      padding: 2rem;
    }

    .kiosk-issued-icon {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: #28c76f;
      color: #fff;
      font-size: 3.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: kiosk-issued-pop .3s ease-out;
    }

    .kiosk-issued-text {
      font-size: 1.6rem;
      font-weight: 700;
    }

    .kiosk-issued-sub {
      color: rgba(255, 255, 255, .6);
      font-size: 1rem;
    }

    @keyframes kiosk-issued-pop {
      0% { transform: scale(.4); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }

    .kiosk-card-logo {
      display: block;
      max-height: 72px;
      max-width: 70%;
      margin: 0 auto 1.1rem;
      background: #fff;
      padding: .6rem 1.25rem;
      border-radius: 12px;
    }

    /* Reload / fullscreen toggle — fixed corners so they're reachable from
       both the idle slideshow and the pending-request card. */
    #kiosk-reload-btn, #kiosk-fullscreen-btn {
      position: fixed;
      top: .75rem;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: rgba(255, 255, 255, .08);
      border: 1px solid rgba(255, 255, 255, .18);
      color: #fff;
      font-size: 1.2rem;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 60;
    }

    #kiosk-fullscreen-btn { left: .75rem; }
    #kiosk-reload-btn { right: .75rem; }

    #kiosk-my-transactions-btn {
      position: fixed;
      bottom: .75rem;
      left: .75rem;
      z-index: 60;
      background: rgba(255, 255, 255, .08);
      border: 1px solid rgba(255, 255, 255, .18);
      color: #fff;
      cursor: pointer;
      font-size: .8rem;
      font-weight: 600;
      padding: .6rem 1.1rem;
      border-radius: 999px;
    }

    .kiosk-history-modal { max-width: 720px; text-align: left; }
    .kiosk-history-modal h3 { text-align: center; margin-bottom: .25rem; }

    .kiosk-history-employee {
      text-align: center;
      color: rgba(255, 255, 255, .55);
      font-size: .9rem;
      margin-bottom: 1rem;
    }

    .kiosk-history-date-filter {
      display: flex;
      gap: .75rem;
      margin-bottom: 1.1rem;
      flex-wrap: wrap;
    }

    .kiosk-history-date-filter label {
      flex: 1 1 130px;
      font-size: .8rem;
      color: rgba(255, 255, 255, .6);
      display: flex;
      flex-direction: column;
      gap: .3rem;
    }

    .kiosk-history-date-filter input[type="date"] {
      background: #2c3044;
      border: 1px solid rgba(255, 255, 255, .15);
      color: #fff;
      border-radius: 10px;
      padding: .5rem .6rem;
      font-size: .9rem;
    }

    #kiosk-history-list-wrap {
      max-height: 50vh;
      overflow: auto;
      margin-bottom: 1.25rem;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, .1);
    }

    .kiosk-history-table {
      width: 100%;
      border-collapse: collapse;
      font-size: .85rem;
    }

    .kiosk-history-table th, .kiosk-history-table td {
      padding: .6rem .75rem;
      text-align: left;
      border-bottom: 1px solid rgba(255, 255, 255, .08);
      vertical-align: top;
    }

    .kiosk-history-table th {
      background: #2c3044;
      color: rgba(255, 255, 255, .7);
      font-size: .72rem;
      text-transform: uppercase;
      letter-spacing: .04em;
      position: sticky;
      top: 0;
    }

    .kiosk-history-table tbody tr:nth-child(even) { background: rgba(255, 255, 255, .03); }

    #kiosk-history-empty {
      display: none;
      text-align: center;
      color: rgba(255, 255, 255, .5);
      padding: 2rem 0;
    }

    .kiosk-spinner {
      display: inline-block;
      width: 1.1em;
      height: 1.1em;
      border-radius: 50%;
      border: .18em solid rgba(120, 120, 120, .35);
      border-top-color: currentColor;
      animation: kiosk-spin .7s linear infinite;
      vertical-align: -0.2em;
      margin-right: .5em;
    }

    @keyframes kiosk-spin { to { transform: rotate(360deg); } }

    /* Small-screen responsiveness — everything above is sized for a large
       tablet. html/body deliberately never scroll (kiosk mode), so as a
       safety net the card/modals scroll internally instead of silently
       clipping content that doesn't fit a smaller screen. */
    #kiosk-card, .kiosk-modal {
      max-height: calc(100vh - 2rem);
      overflow-y: auto;
    }

    @media (max-width: 600px) {
      #kiosk-pending-overlay, .kiosk-modal-overlay { padding: 1rem; }
      #kiosk-card, .kiosk-modal { max-height: calc(100vh - 1.5rem); }

      #kiosk-not-configured h1, #kiosk-device-disabled h1 { font-size: 1.25rem; }
      #kiosk-not-configured p, #kiosk-device-disabled p { font-size: .9rem; }
      #kiosk-slideshow-empty { font-size: 1.3rem; }

      #kiosk-card { border-radius: 18px; padding: 1.5rem 1.25rem; }

      .kiosk-card-header { gap: .75rem; margin-bottom: 1rem; }
      .kiosk-avatar { width: 48px; height: 48px; font-size: 1.3rem; }
      .kiosk-card-header h2 { font-size: 1.15rem; }
      .kiosk-card-header .kiosk-sub { font-size: .85rem; }

      #kiosk-more-badge { font-size: .7rem; padding: .25rem .55rem; }

      .kiosk-queue-nav { gap: .5rem; margin: -.1rem 0 .85rem; }
      .kiosk-nav-btn { width: 36px; height: 36px; font-size: 1.1rem; }
      .kiosk-queue-count { font-size: .8rem; padding: .4rem .8rem; }

      .kiosk-meta-row { flex-wrap: wrap; gap: .5rem 1rem; font-size: .85rem; margin-bottom: 1rem; }

      #kiosk-items { max-height: 26vh; margin-bottom: 1.25rem; }
      #kiosk-items li { font-size: 1rem; padding: .5rem 0; }

      .kiosk-stage-tab { font-size: .8rem; padding: .5rem .85rem; }
      .kiosk-item-qty-input { width: 3.5rem; font-size: 1rem; }
      .kiosk-item-remove-btn { width: 1.7rem; height: 1.7rem; font-size: 1rem; }

      .kiosk-actions { gap: .6rem; }
      .kiosk-btn { padding: 1rem; font-size: 1.05rem; border-radius: 12px; }

      .kiosk-modal { border-radius: 18px; padding: 1.25rem; }
      .kiosk-modal h3 { font-size: 1.1rem; }
      .kiosk-modal-cancel { padding: .65rem 1.25rem; font-size: .9rem; }

      #kiosk-pin-display { font-size: 1.8rem; letter-spacing: .35rem; margin: .75rem 0; }
      .kiosk-pinpad { gap: .5rem; margin-bottom: 1rem; }
      .kiosk-pinpad button { font-size: 1.25rem; padding: .85rem 0; border-radius: 12px; }

      .kiosk-reason-list button { font-size: 1rem; padding: .9rem; }

      .kiosk-queue-item { padding: .7rem .9rem; }
      .kiosk-queue-item-name { font-size: .95rem; }
      .kiosk-queue-item-sub { font-size: .8rem; }

      #kiosk-signature-canvas { height: 180px; }

      .kiosk-issued-icon { width: 90px; height: 90px; font-size: 2.6rem; }
      .kiosk-issued-text { font-size: 1.3rem; }

      .kiosk-card-logo { max-height: 48px; padding: .45rem .9rem; margin-bottom: .85rem; }
      #kiosk-reload-btn, #kiosk-fullscreen-btn { width: 36px; height: 36px; font-size: 1rem; }
      #kiosk-my-transactions-btn { font-size: .75rem; padding: .5rem .9rem; }
      .kiosk-history-table { font-size: .78rem; }
      .kiosk-history-table th, .kiosk-history-table td { padding: .45rem .55rem; }
      .kiosk-history-date-filter label { flex-basis: 100px; }
    }

    @media (max-width: 360px) {
      .kiosk-avatar { width: 40px; height: 40px; font-size: 1.1rem; }
      .kiosk-card-header h2 { font-size: 1rem; }
      #kiosk-items li { font-size: .9rem; }
      .kiosk-btn { font-size: .95rem; padding: .85rem; }
    }

    @media (max-height: 480px) {
      #kiosk-pending-overlay, .kiosk-modal-overlay { padding: .75rem; }
      #kiosk-card, .kiosk-modal { max-height: calc(100vh - 1rem); }
      .kiosk-card-header { margin-bottom: .6rem; }
      #kiosk-items { max-height: 22vh; margin-bottom: .85rem; }
      #kiosk-signature-canvas { height: 130px; }
    }
  </style>
</head>
<body>

  <div id="kiosk-slideshow">
    <div id="kiosk-slideshow-empty">STORE MATERIAL ISSUE</div>
  </div>

  <div id="kiosk-not-configured">
    <h1>Kiosk not configured</h1>
    <p>This tablet has no valid device token. Scan the setup QR code again or contact IT support.</p>
  </div>

  <div id="kiosk-device-disabled">
    <h1 id="kiosk-device-disabled-title">Device disabled</h1>
    <p id="kiosk-device-disabled-message">This kiosk has been deactivated. Contact your administrator to reactivate it.</p>
  </div>

  <div id="kiosk-pending-overlay">
    <div class="kiosk-stage-tabs" id="kiosk-stage-tabs">
      <button type="button" class="kiosk-stage-tab active" id="kiosk-stage-issue-tab">To Issue <span class="kiosk-stage-tab-badge" id="kiosk-stage-issue-badge">0</span></button>
      <button type="button" class="kiosk-stage-tab" id="kiosk-stage-receive-tab">To Receive <span class="kiosk-stage-tab-badge" id="kiosk-stage-receive-badge">0</span></button>
    </div>
    <div id="kiosk-card">
      @if($logoUrl)
      <img src="{{ $logoUrl }}" alt="" class="kiosk-card-logo">
      @endif
      <div class="kiosk-card-header">
        <div class="kiosk-avatar" id="kiosk-therapist-avatar">?</div>
        <div>
          <h2 id="kiosk-therapist-name">—</h2>
          <div class="kiosk-sub" id="kiosk-service-name">—</div>
        </div>
        <div id="kiosk-more-badge"></div>
      </div>
      <div class="kiosk-queue-nav" id="kiosk-queue-nav" style="display:none;">
        <button type="button" class="kiosk-nav-btn" id="kiosk-queue-prev" aria-label="Previous request">&#8249;</button>
        <button type="button" class="kiosk-queue-count" id="kiosk-queue-count">1 of 1</button>
        <button type="button" class="kiosk-nav-btn" id="kiosk-queue-next" aria-label="Next request">&#8250;</button>
      </div>
      <div class="kiosk-meta-row">
        <div>Ticket: <strong id="kiosk-ticket-no">—</strong></div>
        <div>Floor: <strong id="kiosk-floor">—</strong></div>
      </div>
      <ul id="kiosk-items"></ul>
      <div class="kiosk-actions">
        <button type="button" class="kiosk-btn kiosk-btn-issue" id="kiosk-issue-btn">Issue</button>
        <button type="button" class="kiosk-btn kiosk-btn-reject" id="kiosk-reject-btn">Decline</button>
        <button type="button" class="kiosk-btn kiosk-btn-issue" id="kiosk-receive-btn" style="display:none;">Confirm Receipt</button>
      </div>
    </div>
  </div>

  <div class="kiosk-modal-overlay" id="kiosk-queue-overlay">
    <div class="kiosk-modal kiosk-queue-modal">
      <h3>All Pending Requests</h3>
      <div id="kiosk-queue-list"></div>
      <button type="button" class="kiosk-modal-cancel" id="kiosk-queue-close">Close</button>
    </div>
  </div>

  <div id="kiosk-issued-overlay">
    <div class="kiosk-issued-icon">&#10003;</div>
    <div class="kiosk-issued-text" id="kiosk-issued-text-label">Materials Issued</div>
    <div class="kiosk-issued-sub" id="kiosk-issued-sub"></div>
  </div>

  <div class="kiosk-modal-overlay" id="kiosk-pin-overlay">
    <div class="kiosk-modal">
      <h3>Enter Store PIN</h3>
      <div class="kiosk-signature-employee" id="kiosk-pin-employee-label"></div>
      <div class="kiosk-modal-error" id="kiosk-pin-error"></div>
      <div id="kiosk-pin-display"></div>
      <div class="kiosk-pinpad">
        <button type="button" data-digit="1">1</button>
        <button type="button" data-digit="2">2</button>
        <button type="button" data-digit="3">3</button>
        <button type="button" data-digit="4">4</button>
        <button type="button" data-digit="5">5</button>
        <button type="button" data-digit="6">6</button>
        <button type="button" data-digit="7">7</button>
        <button type="button" data-digit="8">8</button>
        <button type="button" data-digit="9">9</button>
        <button type="button" id="kiosk-pin-clear">Clear</button>
        <button type="button" data-digit="0">0</button>
        <button type="button" id="kiosk-pin-backspace">&#9003;</button>
      </div>
      <div class="kiosk-actions">
        <button type="button" class="kiosk-btn kiosk-btn-issue" id="kiosk-pin-submit">Submit</button>
      </div>
      <div style="margin-top:1rem;">
        <button type="button" class="kiosk-modal-cancel" id="kiosk-pin-cancel">Cancel</button>
      </div>
    </div>
  </div>

  <div class="kiosk-modal-overlay" id="kiosk-method-choice-overlay">
    <div class="kiosk-modal">
      <h3>How will you confirm?</h3>
      <div class="kiosk-reason-list">
        <button type="button" id="kiosk-choose-pin">Enter PIN</button>
        <button type="button" id="kiosk-choose-signature">Sign</button>
      </div>
      <button type="button" class="kiosk-modal-cancel" id="kiosk-method-choice-cancel">Cancel</button>
    </div>
  </div>

  <div class="kiosk-modal-overlay" id="kiosk-approve-officer-overlay">
    <div class="kiosk-modal">
      <h3>Select Your Name</h3>
      <div class="kiosk-reason-list" id="kiosk-approve-officer-list"></div>
      <div id="kiosk-approve-officer-empty" class="kiosk-signature-officer-empty">No officers configured. Contact your administrator.</div>
      <button type="button" class="kiosk-modal-cancel" id="kiosk-approve-officer-cancel">Cancel</button>
    </div>
  </div>

  <div class="kiosk-modal-overlay" id="kiosk-signature-overlay">
    <div class="kiosk-modal kiosk-signature-modal">
      <h3>Sign to Confirm</h3>
      <div class="kiosk-signature-employee" id="kiosk-signature-employee-label"></div>
      <div class="kiosk-modal-error" id="kiosk-signature-error"></div>
      <div class="kiosk-signature-pad-wrap">
        <canvas id="kiosk-signature-canvas" width="640" height="260"></canvas>
        <div class="kiosk-signature-hint" id="kiosk-signature-hint">Sign here with your finger</div>
      </div>
      <div class="kiosk-actions">
        <button type="button" class="kiosk-btn kiosk-btn-issue" id="kiosk-signature-submit">Submit</button>
        <button type="button" class="kiosk-btn kiosk-btn-reject" id="kiosk-signature-clear">Clear</button>
      </div>
      <div style="margin-top:1rem;">
        <button type="button" class="kiosk-modal-cancel" id="kiosk-signature-cancel">Cancel</button>
      </div>
    </div>
  </div>

  <div class="kiosk-modal-overlay" id="kiosk-reason-overlay">
    <div class="kiosk-modal">
      <h3>Reason for Declining</h3>
      <div class="kiosk-reason-list">
        <button type="button" data-reason="out_of_stock">Out of Stock</button>
        <button type="button" data-reason="wrong_item">Wrong Item</button>
        <button type="button" data-reason="other">Other</button>
      </div>
      <button type="button" class="kiosk-modal-cancel" id="kiosk-reason-cancel">Cancel</button>
    </div>
  </div>

  <div class="kiosk-modal-overlay" id="kiosk-history-officer-overlay">
    <div class="kiosk-modal">
      <h3>Who Are You?</h3>
      <div class="kiosk-reason-list" id="kiosk-history-officer-list"></div>
      <div id="kiosk-history-officer-empty" class="kiosk-signature-officer-empty">No officers configured. Contact your administrator.</div>
      <button type="button" class="kiosk-modal-cancel" id="kiosk-history-officer-cancel">Cancel</button>
    </div>
  </div>

  <div class="kiosk-modal-overlay" id="kiosk-history-pin-overlay">
    <div class="kiosk-modal">
      <h3>Enter Your PIN</h3>
      <div class="kiosk-signature-employee" id="kiosk-history-pin-employee-label"></div>
      <div class="kiosk-modal-error" id="kiosk-history-pin-error"></div>
      <div id="kiosk-history-pin-display"></div>
      <div class="kiosk-pinpad">
        <button type="button" data-history-digit="1">1</button>
        <button type="button" data-history-digit="2">2</button>
        <button type="button" data-history-digit="3">3</button>
        <button type="button" data-history-digit="4">4</button>
        <button type="button" data-history-digit="5">5</button>
        <button type="button" data-history-digit="6">6</button>
        <button type="button" data-history-digit="7">7</button>
        <button type="button" data-history-digit="8">8</button>
        <button type="button" data-history-digit="9">9</button>
        <button type="button" id="kiosk-history-pin-clear">Clear</button>
        <button type="button" data-history-digit="0">0</button>
        <button type="button" id="kiosk-history-pin-backspace">&#9003;</button>
      </div>
      <div class="kiosk-history-date-filter">
        <label>From <input type="date" id="kiosk-history-date-from"></label>
        <label>To <input type="date" id="kiosk-history-date-to"></label>
      </div>
      <div class="kiosk-actions">
        <button type="button" class="kiosk-btn kiosk-btn-issue" id="kiosk-history-pin-submit">View</button>
      </div>
      <div style="margin-top:1rem;">
        <button type="button" class="kiosk-modal-cancel" id="kiosk-history-pin-cancel">Cancel</button>
      </div>
    </div>
  </div>

  <div class="kiosk-modal-overlay" id="kiosk-history-overlay">
    <div class="kiosk-modal kiosk-history-modal">
      <h3>My Transactions</h3>
      <div class="kiosk-history-employee" id="kiosk-history-employee"></div>
      <div id="kiosk-history-list-wrap">
        <table class="kiosk-history-table">
          <thead>
            <tr><th>Date</th><th>Service</th><th>Ticket / Floor</th><th>Items</th></tr>
          </thead>
          <tbody id="kiosk-history-table-body"></tbody>
        </table>
      </div>
      <div id="kiosk-history-empty">No transactions yet.</div>
      <button type="button" class="kiosk-modal-cancel" id="kiosk-history-close">Close</button>
    </div>
  </div>

  <div id="kiosk-toast"></div>

  <button type="button" id="kiosk-fullscreen-btn" aria-label="Toggle fullscreen" title="Toggle fullscreen">&#9974;</button>
  <button type="button" id="kiosk-reload-btn" aria-label="Reload page" title="Reload page">&#8635;</button>
  <button type="button" id="kiosk-my-transactions-btn">My Transactions</button>

  <div id="kiosk-device-label">{{ $deviceName }}</div>

  <script>

 
    (function () {
      var POLL_INTERVAL_MS = 6000;
      var SLIDESHOW_INTERVAL_MS = 7000;
      var slideshowImages = @json($slideshowImages);

      var token = null;
      var pollTimer = null;
      var slideshowTimer = null;
      var slideshowIndex = 0;
      var currentQueue = [];
      var currentReceiveQueue = [];
      // Which queue/card is currently being acted on — 'issue' (store
      // officer confirming + adjusting items) or 'receive' (therapist
      // confirming they got what was handed over). Drives both what
      // renderCard() shows and which endpoint the PIN/signature submit
      // handlers post to.
      var activeStage = 'issue';
      var activeRequestId = null;
      var pinBuffer = '';
      var currentApprovalMethod = 'pin';
      var selectedSignatureEmployeeId = null;
      var selectedSignatureEmployeeName = '';
      var selectedPinEmployeeId = null;
      var selectedPinEmployeeName = '';
      // Officer's per-item qty edits for the currently open "issue" stage
      // card — keyed by material_issue_item_id. Reset on every renderCard().
      var itemAdjustments = {};

      function $(id) { return document.getElementById(id); }

      function getActiveQueue() {
        return activeStage === 'receive' ? currentReceiveQueue : currentQueue;
      }

      function findQueueItem(stage, requestId) {
        var queue = stage === 'receive' ? currentReceiveQueue : currentQueue;
        return queue.find(function (r) { return r.id === requestId; });
      }

      function updateStageTabBadges() {
        $('kiosk-stage-issue-badge').textContent = currentQueue.length;
        $('kiosk-stage-receive-badge').textContent = currentReceiveQueue.length;
      }

      // Disables a button and swaps in a spinner + label while its request
      // is in flight — otherwise a slow network makes a tap look ignored
      // and invites a double-submit.
      function setButtonLoading(btn, isLoading, loadingLabel) {
        if (isLoading) {
          if (btn.dataset.originalHtml === undefined) {
            btn.dataset.originalHtml = btn.innerHTML;
          }
          btn.disabled = true;
          btn.innerHTML = '<span class="kiosk-spinner"></span>' + (loadingLabel || 'Please wait…');
        } else {
          btn.disabled = false;
          if (btn.dataset.originalHtml !== undefined) {
            btn.innerHTML = btn.dataset.originalHtml;
            delete btn.dataset.originalHtml;
          }
        }
      }

      function captureToken() {
        var params = new URLSearchParams(window.location.search);
        var urlToken = params.get('token');

        if (urlToken) {
          localStorage.setItem('kiosk_token', urlToken);
          var cleanUrl = window.location.pathname;
          window.history.replaceState(null, '', cleanUrl);
          return urlToken;
        }

        return localStorage.getItem('kiosk_token');
      }

      function showToast(message, isError) {
        var toast = $('kiosk-toast');
        toast.textContent = message;
        toast.className = isError ? 'show error' : 'show';
        setTimeout(function () { toast.className = ''; }, 2200);
      }

      function apiFetch(path, options) {
        options = options || {};
        options.headers = Object.assign({}, options.headers, { 'X-Kiosk-Token': token });

        return fetch(path, options).then(function (res) {
          return res.json().then(function (body) {
            return { ok: res.ok, status: res.status, body: body };
          });
        });
      }

      function startSlideshow() {
        if (!slideshowImages.length) {
          return;
        }

        $('kiosk-slideshow-empty').style.display = 'none';

        var container = $('kiosk-slideshow');
        slideshowImages.forEach(function (src, i) {
          var img = document.createElement('img');
          img.src = src;
          if (i === 0) img.className = 'active';
          container.appendChild(img);
        });

        slideshowTimer = setInterval(function () {
          var imgs = container.querySelectorAll('img');
          if (!imgs.length) return;
          imgs[slideshowIndex].classList.remove('active');
          slideshowIndex = (slideshowIndex + 1) % imgs.length;
          imgs[slideshowIndex].classList.add('active');
        }, SLIDESHOW_INTERVAL_MS);
      }

      function updateQueueNav() {
        var nav = $('kiosk-queue-nav');
        var moreBadge = $('kiosk-more-badge');
        var queue = getActiveQueue();

        if (queue.length <= 1) {
          nav.style.display = 'none';
          moreBadge.style.display = 'none';
          return;
        }

        var index = queue.findIndex(function (r) { return r.id === activeRequestId; });
        if (index < 0) index = 0;

        nav.style.display = 'flex';
        $('kiosk-queue-count').textContent = (index + 1) + ' of ' + queue.length;

        var remaining = queue.length - (index + 1);
        if (remaining > 0) {
          moreBadge.style.display = 'inline-block';
          moreBadge.textContent = '+' + remaining + ' more waiting';
        } else {
          moreBadge.style.display = 'none';
        }

        $('kiosk-queue-prev').disabled = index <= 0;
        $('kiosk-queue-next').disabled = index >= queue.length - 1;
      }

      // stage: 'issue' (store officer — items are editable, Issue/Decline
      // shown) or 'receive' (therapist — items read-only as actually
      // issued, single Confirm Receipt button shown).
      function renderCard(item, stage) {
        activeStage = stage;
        activeRequestId = item.id;
        itemAdjustments = {};

        $('kiosk-stage-issue-tab').classList.toggle('active', stage === 'issue');
        $('kiosk-stage-receive-tab').classList.toggle('active', stage === 'receive');

        var initial = (item.therapist_name || '?').trim().charAt(0).toUpperCase();
        $('kiosk-therapist-avatar').textContent = initial || '?';
        $('kiosk-therapist-name').textContent = item.therapist_name || 'N/A';
        $('kiosk-service-name').textContent = item.service_name || 'N/A';
        $('kiosk-ticket-no').textContent = item.ticket_no || 'N/A';
        $('kiosk-floor').textContent = item.floor || 'N/A';

        var list = $('kiosk-items');
        list.innerHTML = '';
        (item.items || []).forEach(function (line) {
          var li = document.createElement('li');
          var nameSpan = document.createElement('span');
          nameSpan.textContent = line.name;
          li.appendChild(nameSpan);

          if (stage === 'issue') {
            itemAdjustments[line.id] = parseFloat(line.qty) || 0;

            var control = document.createElement('span');
            control.className = 'kiosk-item-qty-control';

            var qtyInput = document.createElement('input');
            qtyInput.type = 'number';
            qtyInput.min = '0';
            qtyInput.max = String(line.qty);
            qtyInput.step = 'any';
            qtyInput.value = line.qty;
            qtyInput.className = 'kiosk-item-qty-input';
            qtyInput.addEventListener('input', function () {
              var requested = parseFloat(line.qty) || 0;
              var val = Math.max(0, Math.min(requested, parseFloat(qtyInput.value) || 0));
              itemAdjustments[line.id] = val;
              li.classList.toggle('kiosk-item-removed', val <= 0);
            });

            var unitSpan = document.createElement('span');
            unitSpan.className = 'kiosk-item-unit';
            unitSpan.textContent = line.unit || '';

            var removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'kiosk-item-remove-btn';
            removeBtn.textContent = '×';
            removeBtn.setAttribute('aria-label', 'Remove ' + line.name);
            removeBtn.addEventListener('click', function () {
              qtyInput.value = '0';
              itemAdjustments[line.id] = 0;
              li.classList.add('kiosk-item-removed');
            });

            control.appendChild(qtyInput);
            control.appendChild(unitSpan);
            control.appendChild(removeBtn);
            li.appendChild(control);
          } else {
            var qtySpan = document.createElement('span');
            qtySpan.textContent = line.qty + (line.unit ? ' ' + line.unit : '');
            li.appendChild(qtySpan);
          }

          list.appendChild(li);
        });

        $('kiosk-issue-btn').style.display = stage === 'issue' ? '' : 'none';
        $('kiosk-reject-btn').style.display = stage === 'issue' ? '' : 'none';
        $('kiosk-receive-btn').style.display = stage === 'receive' ? '' : 'none';

        updateQueueNav();

        $('kiosk-pending-overlay').style.display = 'flex';
      }

      function hideCard() {
        $('kiosk-pending-overlay').style.display = 'none';
        activeRequestId = null;
      }

      // Switches which queue's card is showing (tab tap, or poll() falling
      // back to whichever queue still has something once the active one
      // runs dry). Renders that queue's first item, or hides the card
      // entirely if it's empty too — poll() only calls this when it already
      // knows at least one of the two queues has items.
      function switchStage(stage) {
        var queue = stage === 'receive' ? currentReceiveQueue : currentQueue;

        activeStage = stage;
        $('kiosk-stage-issue-tab').classList.toggle('active', stage === 'issue');
        $('kiosk-stage-receive-tab').classList.toggle('active', stage === 'receive');

        if (queue.length) {
          renderCard(queue[0], stage);
        } else {
          hideCard();
        }
      }

      $('kiosk-stage-issue-tab').addEventListener('click', function () { switchStage('issue'); });
      $('kiosk-stage-receive-tab').addEventListener('click', function () { switchStage('receive'); });

      // Big, hard-to-miss confirmation shown for a beat before the UI moves
      // on to the next request (or back to the slideshow), instead of the
      // card just vanishing. heading distinguishes the store officer's
      // "Materials Issued" step from the therapist's "Receipt Confirmed"
      // step — same overlay markup for both (see showIssuedConfirmation()/
      // showReceivedConfirmation() below).
      function showConfirmationOverlay(item, heading, onDone) {
        var sub = item
          ? (item.therapist_name || 'N/A') + ' — ' + (item.service_name || 'N/A')
          : '';
        $('kiosk-issued-text-label').textContent = heading;
        $('kiosk-issued-sub').textContent = sub;
        $('kiosk-issued-overlay').style.display = 'flex';

        setTimeout(function () {
          $('kiosk-issued-overlay').style.display = 'none';
          onDone();
        }, 1800);
      }

      function showIssuedConfirmation(item, onDone) {
        showConfirmationOverlay(item, 'Materials Issued', onDone);
      }

      function showReceivedConfirmation(item, onDone) {
        showConfirmationOverlay(item, 'Receipt Confirmed', onDone);
      }

      // ---- Queue navigation (prev/next arrows + "View All" expanded list) ----
      $('kiosk-queue-prev').addEventListener('click', function () {
        var queue = getActiveQueue();
        var index = queue.findIndex(function (r) { return r.id === activeRequestId; });
        if (index > 0) renderCard(queue[index - 1], activeStage);
      });

      $('kiosk-queue-next').addEventListener('click', function () {
        var queue = getActiveQueue();
        var index = queue.findIndex(function (r) { return r.id === activeRequestId; });
        if (index >= 0 && index < queue.length - 1) renderCard(queue[index + 1], activeStage);
      });

      function renderQueueList() {
        var container = $('kiosk-queue-list');
        container.innerHTML = '';
        var stage = activeStage;

        getActiveQueue().forEach(function (item) {
          var row = document.createElement('div');
          row.className = 'kiosk-queue-item' + (item.id === activeRequestId ? ' active' : '');

          var info = document.createElement('div');
          var name = document.createElement('div');
          name.className = 'kiosk-queue-item-name';
          name.textContent = item.therapist_name || 'N/A';
          var sub = document.createElement('div');
          sub.className = 'kiosk-queue-item-sub';
          sub.textContent = (item.service_name || 'N/A') + ' · Ticket ' + (item.ticket_no || 'N/A');
          info.appendChild(name);
          info.appendChild(sub);

          var count = document.createElement('div');
          count.className = 'kiosk-queue-item-count';
          count.textContent = (item.items || []).length + ' item' + ((item.items || []).length === 1 ? '' : 's');

          row.appendChild(info);
          row.appendChild(count);

          row.addEventListener('click', function () {
            renderCard(item, stage);
            $('kiosk-queue-overlay').style.display = 'none';
          });

          container.appendChild(row);
        });
      }

      $('kiosk-queue-count').addEventListener('click', function () {
        renderQueueList();
        $('kiosk-queue-overlay').style.display = 'flex';
      });

      $('kiosk-queue-close').addEventListener('click', function () {
        $('kiosk-queue-overlay').style.display = 'none';
      });

      function poll() {
        Promise.all([
          apiFetch('/store-kiosk/pending'),
          apiFetch('/store-kiosk/pending-receipt')
        ]).then(function (results) {
          var issueRes = results[0];
          var receiveRes = results[1];

          if (issueRes.status === 401) {
            handleKioskUnauthorized(issueRes.body);
            return;
          }

          if (receiveRes.status === 401) {
            handleKioskUnauthorized(receiveRes.body);
            return;
          }

          if (!issueRes.ok || !receiveRes.ok) {
            return;
          }

          currentQueue = issueRes.body.requests || [];
          currentReceiveQueue = receiveRes.body.requests || [];
          currentApprovalMethod = issueRes.body.approval_method === 'signature' ? 'signature' : 'pin';
          updateStageTabBadges();

          if (!currentQueue.length && !currentReceiveQueue.length) {
            hideCard();
            return;
          }

          // Keep showing the currently open card if it is still in its
          // stage's queue; otherwise fall back to whichever stage actually
          // has something, preferring to stay on the currently active tab.
          var activeQueue = getActiveQueue();
          var stillActive = activeRequestId && activeQueue.some(function (r) { return r.id === activeRequestId; });

          if (stillActive) {
            updateQueueNav();

            if ($('kiosk-queue-overlay').style.display === 'flex') {
              renderQueueList();
            }
            return;
          }

          if (getActiveQueue().length) {
            renderCard(getActiveQueue()[0], activeStage);
          } else {
            switchStage(activeStage === 'issue' ? 'receive' : 'issue');
          }
        }).catch(function () {
          // Network hiccup — the next poll tick will retry silently.
        });
      }

      // Device-level 401s ("this token is dead") are told apart from a wrong
      // PIN's 401 ("that specific approval failed") by this error code —
      // only device-level ones stop polling and take over the screen.
      var KIOSK_UNAUTHORIZED_COPY = {
        missing_token: {
          title: 'Not Configured',
          message: 'This tablet has no valid device token. Scan the setup QR code again or contact IT support.'
        },
        invalid_token: {
          title: 'Setup Link Expired',
          message: "This kiosk's access token is no longer valid — it was likely replaced from the admin panel. Ask an administrator for a new setup link."
        },
        device_inactive: {
          title: 'Device Disabled',
          message: 'This kiosk has been deactivated. Contact your administrator to reactivate it.'
        }
      };

      function isDeviceLevelError(body) {
        return !!(body && KIOSK_UNAUTHORIZED_COPY[body.error]);
      }

      function handleKioskUnauthorized(body) {
        var copy = (body && KIOSK_UNAUTHORIZED_COPY[body.error]) || KIOSK_UNAUTHORIZED_COPY.device_inactive;

        clearInterval(pollTimer);
        $('kiosk-pending-overlay').style.display = 'none';
        $('kiosk-slideshow').style.display = 'none';
        $('kiosk-device-disabled-title').textContent = copy.title;
        $('kiosk-device-disabled-message').textContent = copy.message;
        $('kiosk-device-disabled').style.display = 'flex';
      }

      function startPolling() {
        poll();
        pollTimer = setInterval(poll, POLL_INTERVAL_MS);
      }

      // ---- PIN pad ----
      function openPinPad() {
        pinBuffer = '';
        $('kiosk-pin-display').textContent = '';
        $('kiosk-pin-error').textContent = '';
        $('kiosk-pin-employee-label').textContent = selectedPinEmployeeName
          ? 'PIN for: ' + selectedPinEmployeeName
          : '';
        $('kiosk-pin-overlay').style.display = 'flex';
      }

      function closePinPad() {
        $('kiosk-pin-overlay').style.display = 'none';
        pinBuffer = '';
        selectedPinEmployeeId = null;
        selectedPinEmployeeName = '';
      }

      function updatePinDisplay() {
        $('kiosk-pin-display').textContent = pinBuffer.split('').map(function () { return '•'; }).join(' ');
      }

      document.querySelectorAll('.kiosk-pinpad button[data-digit]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (pinBuffer.length >= 6) return;
          pinBuffer += btn.getAttribute('data-digit');
          updatePinDisplay();
        });
      });

      $('kiosk-pin-clear').addEventListener('click', function () {
        pinBuffer = '';
        updatePinDisplay();
      });

      $('kiosk-pin-backspace').addEventListener('click', function () {
        pinBuffer = pinBuffer.slice(0, -1);
        updatePinDisplay();
      });

      $('kiosk-pin-cancel').addEventListener('click', closePinPad);

      // Builds the {id, qty_issued} payload from the officer's edits —
      // only meaningful for the 'issue' stage (the 'receive' stage sends
      // no items; it's purely a second sign-off, see confirmReceipt()).
      function buildItemAdjustmentsPayload() {
        return Object.keys(itemAdjustments).map(function (id) {
          return { id: Number(id), qty_issued: itemAdjustments[id] };
        });
      }

      $('kiosk-pin-submit').addEventListener('click', function () {
        if (!activeRequestId) {
          return;
        }

        if (!selectedPinEmployeeId) {
          $('kiosk-pin-error').textContent = 'Select your name first.';
          return;
        }

        if (pinBuffer.length < 4) {
          $('kiosk-pin-error').textContent = 'Enter your PIN.';
          return;
        }

        var btn = $('kiosk-pin-submit');
        setButtonLoading(btn, true, 'Submitting…');

        var stage = activeStage;
        var endpoint = stage === 'receive' ? '/store-kiosk/confirm-receipt' : '/store-kiosk/confirm-issue';
        var payload = { material_issue_request_id: activeRequestId, pin: pinBuffer, employee_id: selectedPinEmployeeId };
        if (stage === 'issue') {
          payload.items = buildItemAdjustmentsPayload();
        }

        apiFetch(endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        }).then(function (res) {
          setButtonLoading(btn, false);

          if (isDeviceLevelError(res.body)) {
            closePinPad();
            handleKioskUnauthorized(res.body);
            return;
          }

          if (!res.ok) {
            pinBuffer = '';
            updatePinDisplay();
            $('kiosk-pin-error').textContent = res.body.message || 'Incorrect PIN.';
            return;
          }

          var confirmedRequestId = activeRequestId;
          var confirmedItem = findQueueItem(stage, confirmedRequestId);

          closePinPad();
          hideCard();

          var onConfirmed = stage === 'receive' ? showReceivedConfirmation : showIssuedConfirmation;
          onConfirmed(confirmedItem, function () {
            // Fresh check rather than trusting the pre-confirmation snapshot —
            // a new request may have arrived during the confirmation.
            poll();
          });
        }).catch(function () {
          setButtonLoading(btn, false);
          $('kiosk-pin-error').textContent = 'Network error — try again.';
        });
      });

      $('kiosk-issue-btn').addEventListener('click', function () {
        if (currentApprovalMethod === 'both') {
          $('kiosk-method-choice-overlay').style.display = 'flex';
        } else if (currentApprovalMethod === 'signature') {
          openApproveOfficerPicker(function (officer) {
            selectedSignatureEmployeeId = officer.id;
            selectedSignatureEmployeeName = officer.name;
            openSignaturePad();
          });
        } else {
          openApproveOfficerPicker(function (officer) {
            selectedPinEmployeeId = officer.id;
            selectedPinEmployeeName = officer.name;
            openPinPad();
          });
        }
      });

      // Same flow as Issue, but scoped to the request's own assigned
      // therapist (officers() narrows the roster when passed
      // material_issue_request_id) — per the product decision to reuse the
      // same approval method/UI for the receiver's confirmation.
      $('kiosk-receive-btn').addEventListener('click', function () {
        if (currentApprovalMethod === 'both') {
          $('kiosk-method-choice-overlay').style.display = 'flex';
        } else if (currentApprovalMethod === 'signature') {
          openApproveOfficerPicker(function (officer) {
            selectedSignatureEmployeeId = officer.id;
            selectedSignatureEmployeeName = officer.name;
            openSignaturePad();
          }, activeRequestId);
        } else {
          openApproveOfficerPicker(function (officer) {
            selectedPinEmployeeId = officer.id;
            selectedPinEmployeeName = officer.name;
            openPinPad();
          }, activeRequestId);
        }
      });

      $('kiosk-choose-pin').addEventListener('click', function () {
        $('kiosk-method-choice-overlay').style.display = 'none';
        openApproveOfficerPicker(function (officer) {
          selectedPinEmployeeId = officer.id;
          selectedPinEmployeeName = officer.name;
          openPinPad();
        }, activeStage === 'receive' ? activeRequestId : undefined);
      });

      $('kiosk-choose-signature').addEventListener('click', function () {
        $('kiosk-method-choice-overlay').style.display = 'none';
        openApproveOfficerPicker(function (officer) {
          selectedSignatureEmployeeId = officer.id;
          selectedSignatureEmployeeName = officer.name;
          openSignaturePad();
        }, activeStage === 'receive' ? activeRequestId : undefined);
      });

      $('kiosk-method-choice-cancel').addEventListener('click', function () {
        $('kiosk-method-choice-overlay').style.display = 'none';
      });

      // ---- "Select Your Name" picker — shown before either the PIN pad or
      // the signature pad, so both approval paths tag a specific officer
      // (same roster as My Transactions). onSelect(officer) runs after a
      // name is tapped; the caller decides what happens next.
      //
      // scopeToRequestId (the receiver-confirmation flow) narrows the
      // roster server-side to just the therapist assigned to that request.
      // When exactly one scoped candidate comes back, skip the tap-a-name
      // step entirely — there's only one possible identity, and the actual
      // confirmation is the PIN/signature step that follows regardless.
      function openApproveOfficerPicker(onSelect, scopeToRequestId) {
        var list = $('kiosk-approve-officer-list');
        var empty = $('kiosk-approve-officer-empty');
        list.innerHTML = '';
        list.style.display = 'flex';
        empty.style.display = 'none';

        var url = '/store-kiosk/officers' + (scopeToRequestId ? ('?material_issue_request_id=' + encodeURIComponent(scopeToRequestId)) : '');

        apiFetch(url).then(function (res) {
          if (isDeviceLevelError(res.body)) {
            handleKioskUnauthorized(res.body);
            return;
          }

          var officers = (res.body && res.body.officers) || [];

          if (!officers.length) {
            list.style.display = 'none';
            empty.textContent = 'No officers configured. Contact your administrator.';
            empty.style.display = 'block';
            return;
          }

          if (res.body.scoped && officers.length === 1) {
            $('kiosk-approve-officer-overlay').style.display = 'none';
            onSelect(officers[0]);
            return;
          }

          officers.forEach(function (officer) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = officer.name;
            btn.addEventListener('click', function () {
              $('kiosk-approve-officer-overlay').style.display = 'none';
              onSelect(officer);
            });
            list.appendChild(btn);
          });
        }).catch(function () {
          list.style.display = 'none';
          empty.textContent = 'Network error — try again.';
          empty.style.display = 'block';
        });

        $('kiosk-approve-officer-overlay').style.display = 'flex';
      }

      $('kiosk-approve-officer-cancel').addEventListener('click', function () {
        $('kiosk-approve-officer-overlay').style.display = 'none';
      });

      // ---- Signature pad (used instead of the PIN pad when the admin has
      // set the kiosk's Approval Method to Signature). Mirrors the proven
      // pattern from clients.blade.php's initSignatureCanvas(): a canvas
      // with FIXED width/height attributes (the pixel buffer), left alone
      // after that — CSS scales how it's displayed, the browser handles the
      // mapping. Deliberately not using getBoundingClientRect()-based
      // dynamic sizing: measuring the canvas while its modal is still
      // display:none returns an all-zero rect, which silently produces a
      // 0x0 pixel buffer — touches register but nothing is ever drawn.
      var sigCanvas = document.getElementById('kiosk-signature-canvas');
      var sigCtx = sigCanvas.getContext('2d');
      var sigDrawing = false;
      var sigHasStroke = false;

      sigCanvas.style.touchAction = 'none';
      sigCtx.strokeStyle = '#007bff';
      sigCtx.lineWidth = 2.5;
      sigCtx.lineCap = 'round';
      sigCtx.lineJoin = 'round';

      function sigPointFromEvent(e) {
        var rect = sigCanvas.getBoundingClientRect();
        var point = e.touches ? e.touches[0] : e;
        return { x: point.clientX - rect.left, y: point.clientY - rect.top };
      }

      function sigStart(e) {
        e.preventDefault();
        sigDrawing = true;
        sigHasStroke = true;
        $('kiosk-signature-hint').style.display = 'none';
        var p = sigPointFromEvent(e);
        sigCtx.beginPath();
        sigCtx.moveTo(p.x, p.y);
      }

      function sigMove(e) {
        if (!sigDrawing) return;
        e.preventDefault();
        var p = sigPointFromEvent(e);
        sigCtx.lineTo(p.x, p.y);
        sigCtx.stroke();
      }

      function sigEnd() {
        sigDrawing = false;
      }

      sigCanvas.addEventListener('mousedown', sigStart);
      sigCanvas.addEventListener('mousemove', sigMove);
      sigCanvas.addEventListener('mouseup', sigEnd);
      sigCanvas.addEventListener('mouseout', sigEnd);
      sigCanvas.addEventListener('touchstart', sigStart, { passive: false });
      sigCanvas.addEventListener('touchmove', sigMove, { passive: false });
      sigCanvas.addEventListener('touchend', sigEnd, { passive: false });

      function clearSignature() {
        sigCtx.clearRect(0, 0, sigCanvas.width, sigCanvas.height);
        sigHasStroke = false;
        $('kiosk-signature-hint').style.display = 'flex';
      }

      function openSignaturePad() {
        clearSignature();
        $('kiosk-signature-error').textContent = '';
        $('kiosk-signature-employee-label').textContent = selectedSignatureEmployeeName
          ? 'Signing as: ' + selectedSignatureEmployeeName
          : '';
        $('kiosk-signature-overlay').style.display = 'flex';
      }

      function closeSignaturePad() {
        $('kiosk-signature-overlay').style.display = 'none';
        selectedSignatureEmployeeId = null;
        selectedSignatureEmployeeName = '';
      }

      $('kiosk-signature-clear').addEventListener('click', clearSignature);
      $('kiosk-signature-cancel').addEventListener('click', closeSignaturePad);

      $('kiosk-signature-submit').addEventListener('click', function () {
        if (!activeRequestId || !sigHasStroke) {
          $('kiosk-signature-error').textContent = 'Please sign before submitting.';
          return;
        }

        var dataUrl = sigCanvas.toDataURL('image/png');
        var btn = $('kiosk-signature-submit');
        setButtonLoading(btn, true, 'Submitting…');

        var stage = activeStage;
        var endpoint = stage === 'receive' ? '/store-kiosk/confirm-receipt' : '/store-kiosk/confirm-issue';
        var payload = { material_issue_request_id: activeRequestId, signature: dataUrl, employee_id: selectedSignatureEmployeeId };
        if (stage === 'issue') {
          payload.items = buildItemAdjustmentsPayload();
        }

        apiFetch(endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        }).then(function (res) {
          setButtonLoading(btn, false);

          if (isDeviceLevelError(res.body)) {
            closeSignaturePad();
            handleKioskUnauthorized(res.body);
            return;
          }

          if (!res.ok) {
            $('kiosk-signature-error').textContent = res.body.message || 'Unable to submit signature.';
            return;
          }

          var confirmedRequestId = activeRequestId;
          var confirmedItem = findQueueItem(stage, confirmedRequestId);

          closeSignaturePad();
          hideCard();

          var onConfirmed = stage === 'receive' ? showReceivedConfirmation : showIssuedConfirmation;
          onConfirmed(confirmedItem, function () {
            poll();
          });
        }).catch(function () {
          setButtonLoading(btn, false);
          $('kiosk-signature-error').textContent = 'Network error — try again.';
        });
      });

      // ---- Reject reason picker ----
      function openReasonPicker() {
        $('kiosk-reason-overlay').style.display = 'flex';
      }

      function closeReasonPicker() {
        $('kiosk-reason-overlay').style.display = 'none';
      }

      $('kiosk-reason-cancel').addEventListener('click', closeReasonPicker);

      document.querySelectorAll('.kiosk-reason-list button[data-reason]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var reason = btn.getAttribute('data-reason');

          if (!activeRequestId) {
            closeReasonPicker();
            return;
          }

          var allReasonButtons = document.querySelectorAll('.kiosk-reason-list button[data-reason]');
          allReasonButtons.forEach(function (b) { b.disabled = true; });
          $('kiosk-reason-cancel').disabled = true;
          setButtonLoading(btn, true, 'Submitting…');

          function restoreReasonButtons() {
            allReasonButtons.forEach(function (b) { b.disabled = false; });
            $('kiosk-reason-cancel').disabled = false;
            setButtonLoading(btn, false);
          }

          apiFetch('/store-kiosk/reject', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ material_issue_request_id: activeRequestId, reason: reason })
          }).then(function (res) {
            restoreReasonButtons();
            closeReasonPicker();

            if (isDeviceLevelError(res.body)) {
              handleKioskUnauthorized(res.body);
              return;
            }

            if (!res.ok) {
              showToast(res.body.message || 'Unable to reject.', true);
              return;
            }

            hideCard();
            showToast('Request rejected.', true);
            poll();
          }).catch(function () {
            restoreReasonButtons();
            closeReasonPicker();
            showToast('Network error — try again.', true);
          });
        });
      });

      $('kiosk-reject-btn').addEventListener('click', openReasonPicker);

      // ---- My Transactions: pick your name (same roster as the signature
      // "Who is Signing?" picker), then confirm with your PIN. Checking the
      // PIN against the SPECIFIC chosen employee — rather than scanning
      // every officer's PIN for a match — also means two officers who
      // happen to share a PIN can't see each other's history by accident.
      var historyPinBuffer = '';
      var selectedHistoryEmployeeId = null;
      var selectedHistoryEmployeeName = '';

      function openHistoryOfficerPicker() {
        var list = $('kiosk-history-officer-list');
        var empty = $('kiosk-history-officer-empty');
        list.innerHTML = '';
        list.style.display = 'flex';
        empty.style.display = 'none';

        apiFetch('/store-kiosk/officers').then(function (res) {
          if (isDeviceLevelError(res.body)) {
            handleKioskUnauthorized(res.body);
            return;
          }

          var officers = (res.body && res.body.officers) || [];

          if (!officers.length) {
            list.style.display = 'none';
            empty.textContent = 'No officers configured. Contact your administrator.';
            empty.style.display = 'block';
            return;
          }

          officers.forEach(function (officer) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = officer.name;
            btn.addEventListener('click', function () {
              selectedHistoryEmployeeId = officer.id;
              selectedHistoryEmployeeName = officer.name;
              $('kiosk-history-officer-overlay').style.display = 'none';
              openHistoryPinPad();
            });
            list.appendChild(btn);
          });
        }).catch(function () {
          list.style.display = 'none';
          empty.textContent = 'Network error — try again.';
          empty.style.display = 'block';
        });

        $('kiosk-history-officer-overlay').style.display = 'flex';
      }

      $('kiosk-history-officer-cancel').addEventListener('click', function () {
        $('kiosk-history-officer-overlay').style.display = 'none';
      });

      $('kiosk-my-transactions-btn').addEventListener('click', openHistoryOfficerPicker);

      function openHistoryPinPad() {
        historyPinBuffer = '';
        $('kiosk-history-pin-display').textContent = '';
        $('kiosk-history-pin-error').textContent = '';
        $('kiosk-history-pin-employee-label').textContent = selectedHistoryEmployeeName
          ? 'PIN for: ' + selectedHistoryEmployeeName
          : '';
        $('kiosk-history-date-from').value = '';
        $('kiosk-history-date-to').value = '';
        $('kiosk-history-pin-overlay').style.display = 'flex';
      }

      function closeHistoryPinPad() {
        $('kiosk-history-pin-overlay').style.display = 'none';
        historyPinBuffer = '';
        selectedHistoryEmployeeId = null;
        selectedHistoryEmployeeName = '';
      }

      function updateHistoryPinDisplay() {
        $('kiosk-history-pin-display').textContent = historyPinBuffer.split('').map(function () { return '•'; }).join(' ');
      }

      document.querySelectorAll('.kiosk-pinpad button[data-history-digit]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (historyPinBuffer.length >= 6) return;
          historyPinBuffer += btn.getAttribute('data-history-digit');
          updateHistoryPinDisplay();
        });
      });

      $('kiosk-history-pin-clear').addEventListener('click', function () {
        historyPinBuffer = '';
        updateHistoryPinDisplay();
      });

      $('kiosk-history-pin-backspace').addEventListener('click', function () {
        historyPinBuffer = historyPinBuffer.slice(0, -1);
        updateHistoryPinDisplay();
      });

      $('kiosk-history-pin-cancel').addEventListener('click', closeHistoryPinPad);

      function renderHistoryList(transactions) {
        var wrap = $('kiosk-history-list-wrap');
        var empty = $('kiosk-history-empty');
        var tbody = $('kiosk-history-table-body');
        tbody.innerHTML = '';

        if (!transactions.length) {
          wrap.style.display = 'none';
          empty.style.display = 'block';
          return;
        }

        wrap.style.display = 'block';
        empty.style.display = 'none';

        transactions.forEach(function (tx) {
          var row = document.createElement('tr');

          var dateTd = document.createElement('td');
          dateTd.textContent = tx.approved_at || '';

          var serviceTd = document.createElement('td');
          serviceTd.textContent = tx.service_name || 'N/A';

          var ticketTd = document.createElement('td');
          ticketTd.textContent = (tx.ticket_no || 'N/A') + ' / ' + (tx.floor || 'N/A');

          var itemsTd = document.createElement('td');
          itemsTd.textContent = (tx.items || []).map(function (it) {
            return it.name + ' x' + it.qty + (it.unit ? ' ' + it.unit : '');
          }).join(', ');

          row.appendChild(dateTd);
          row.appendChild(serviceTd);
          row.appendChild(ticketTd);
          row.appendChild(itemsTd);
          tbody.appendChild(row);
        });
      }

      $('kiosk-history-pin-submit').addEventListener('click', function () {
        if (!selectedHistoryEmployeeId) {
          $('kiosk-history-pin-error').textContent = 'Select your name first.';
          return;
        }

        if (historyPinBuffer.length < 4) {
          $('kiosk-history-pin-error').textContent = 'Enter your PIN.';
          return;
        }

        var btn = $('kiosk-history-pin-submit');
        setButtonLoading(btn, true, 'Checking…');

        apiFetch('/store-kiosk/my-transactions', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            employee_id: selectedHistoryEmployeeId,
            pin: historyPinBuffer,
            date_from: $('kiosk-history-date-from').value || null,
            date_to: $('kiosk-history-date-to').value || null
          })
        }).then(function (res) {
          setButtonLoading(btn, false);

          if (isDeviceLevelError(res.body)) {
            closeHistoryPinPad();
            handleKioskUnauthorized(res.body);
            return;
          }

          if (!res.ok) {
            historyPinBuffer = '';
            updateHistoryPinDisplay();
            $('kiosk-history-pin-error').textContent = res.body.message || 'Incorrect PIN.';
            return;
          }

          closeHistoryPinPad();
          $('kiosk-history-employee').textContent = res.body.employee_name || '';
          renderHistoryList(res.body.transactions || []);
          $('kiosk-history-overlay').style.display = 'flex';
        }).catch(function () {
          setButtonLoading(btn, false);
          $('kiosk-history-pin-error').textContent = 'Network error — try again.';
        });
      });

      $('kiosk-history-close').addEventListener('click', function () {
        $('kiosk-history-overlay').style.display = 'none';
      });

      // ---- Reload ----
      $('kiosk-reload-btn').addEventListener('click', function () {
        window.location.reload();
      });

      // ---- Fullscreen ----
      function isFullscreen() {
        return !!(document.fullscreenElement || document.webkitFullscreenElement);
      }

      function enterFullscreen() {
        var el = document.documentElement;
        var request = el.requestFullscreen || el.webkitRequestFullscreen;
        if (!request) return;
        try {
          var result = request.call(el);
          if (result && result.catch) result.catch(function () {});
        } catch (e) {}
      }

      function exitFullscreen() {
        var exit = document.exitFullscreen || document.webkitExitFullscreen;
        if (!exit) return;
        try {
          var result = exit.call(document);
          if (result && result.catch) result.catch(function () {});
        } catch (e) {}
      }

      function updateFullscreenBtn() {
        $('kiosk-fullscreen-btn').textContent = isFullscreen() ? '⤢' : '⛶';
      }

      $('kiosk-fullscreen-btn').addEventListener('click', function () {
        if (isFullscreen()) {
          exitFullscreen();
        } else {
          enterFullscreen();
        }
      });

      document.addEventListener('fullscreenchange', updateFullscreenBtn);
      document.addEventListener('webkitfullscreenchange', updateFullscreenBtn);
      updateFullscreenBtn();

      // Browsers block programmatic fullscreen without a user gesture, so a
      // silent attempt on boot works in some kiosk/PWA contexts but not a
      // plain browser tab — the first tap anywhere is the fallback gesture.
      document.addEventListener('click', function onceFullscreen() {
        if (!isFullscreen()) enterFullscreen();
        document.removeEventListener('click', onceFullscreen);
      }, { once: true });

      // ---- Boot ----
      token = captureToken();

      if (!token) {
        $('kiosk-not-configured').style.display = 'flex';
        return;
      }

      startSlideshow();
      startPolling();

      // Note: element.click() dispatches a synthetic (isTrusted: false)
      // click — standard desktop Chrome/Edge/Firefox still won't grant
      // fullscreen from it, same as calling enterFullscreen() directly. Left
      // as a button click (rather than calling enterFullscreen() here) in
      // case the tablet's actual browser/WebView is more permissive about
      // what counts as activation.
      // var fullscreenBtn = document.querySelector('#kiosk-fullscreen-btn');
      // if (fullscreenBtn) fullscreenBtn.click();
    })();
    
document.getElementById("kiosk-fullscreen-btn").addEventListener("click", function () {
    console.log("clicked");
});
    $(document).ready(function () {
      // enterFullscreen();
      console.log(document.getElementById("kiosk-fullscreen-btn"));
      var fullscreenBtnAfterAlert = document.querySelector('#kiosk-fullscreen-btn');
      if (fullscreenBtnAfterAlert) fullscreenBtnAfterAlert.click();
    });
  </script>
</body>
</html>
