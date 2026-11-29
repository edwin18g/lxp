<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
.alert-container { display: none !important; } /* this page shows its own messages */
.rp-wrap { min-height: calc(100vh - 360px); display: flex; align-items: center; justify-content: center; padding: 56px 16px; background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 55%, #ecfeff 100%); }
.rp-card { width: 100%; max-width: 420px; background: #fff; border: 1px solid #e5e7eb; border-radius: 18px; padding: 36px 34px 30px; box-shadow: 0 20px 50px rgba(17, 24, 39, 0.08); }
.rp-logo { display: block; text-align: center; margin-bottom: 22px; }
.rp-logo img { height: 40px; width: auto; }
.rp-icon { width: 56px; height: 56px; margin: 0 auto 16px; border-radius: 16px; display: flex; align-items: center; justify-content: center; background: #eef2ff; color: #4f46e5; font-size: 24px; }
.rp-icon.is-ok { background: #ecfdf5; color: #059669; }
.rp-card h1 { margin: 0 0 8px; text-align: center; font-size: 24px; color: #111827; }
.rp-sub { margin: 0 0 24px; text-align: center; font-size: 14.5px; line-height: 1.6; color: #6b7280; }
.rp-sub strong { color: #111827; word-break: break-all; }
.rp-field { margin-bottom: 18px; }
.rp-field label { display: block; margin: 0 0 7px; font-size: 14px; font-weight: 600; color: #374151; }
.rp-input { position: relative; }
.rp-input input { width: 100%; height: 48px; padding: 0 44px 0 14px; border: 1px solid #d1d5db; border-radius: 10px; font-size: 15px; color: #111827; background: #fff; transition: border-color .15s, box-shadow .15s; box-shadow: none; }
.rp-input input:focus { outline: none; border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15); }
.rp-eye { position: absolute; top: 0; right: 0; width: 44px; height: 48px; border: 0; background: none; color: #9ca3af; cursor: pointer; }
.rp-eye:hover { color: #4f46e5; }
.rp-hint { margin-top: 6px; font-size: 12.5px; color: #6b7280; }
.rp-btn { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 48px; border: 0; border-radius: 10px; background: #4f46e5; color: #fff !important; font-size: 15px; font-weight: 600; cursor: pointer; text-decoration: none !important; transition: background .15s; }
.rp-btn:hover { background: #4338ca; }
.rp-btn[disabled] { opacity: .7; cursor: default; }
.rp-btn.is-ghost { background: #fff; color: #4f46e5 !important; border: 1px solid #c7d2fe; margin-top: 10px; }
.rp-btn.is-ghost:hover { background: #eef2ff; }
.rp-alert { display: flex; gap: 10px; align-items: flex-start; margin: 0 0 18px; padding: 12px 14px; border-radius: 10px; font-size: 14px; line-height: 1.5; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; }
.rp-alert.is-ok { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
.rp-alert i { margin-top: 3px; }
.rp-foot { margin: 22px 0 0; text-align: center; font-size: 14px; color: #6b7280; }
.rp-foot a { color: #4f46e5; font-weight: 600; text-decoration: none; }
.rp-foot a:hover { text-decoration: underline; }
@media (max-width: 480px) { .rp-card { padding: 28px 20px 24px; border-radius: 14px; } .rp-wrap { padding: 28px 12px; } }
</style>
