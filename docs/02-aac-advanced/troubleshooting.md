---
slug: troubleshooting
title: "Troubleshooting"
products: [webberzone-ai-account-connector]
sections: ["02-aac-advanced"]
tags: [ai-account-connector, troubleshooting]
status: publish
order: 1
---

[kbtoc]

Fixes for the messages [WebberZone AI Account Connector](https://github.com/WebberZone/webberzone-ai-account-connector) can show while you sign in or generate content.

| Symptom | Cause and fix |
|---|---|
| No ChatGPT card | Check that WebberZone AI Account Connector is active and that you are running WordPress 7.0 or later. From 1.0.1 onward ChatGPT does not need AI Provider for OpenAI. If you still run 1.0.0, update the connector first. |
| No update appears although a newer release exists on GitHub | Updates use published GitHub releases that include a `webberzone-ai-account-connector.zip` asset. Confirm the release is published, not draft only. If you disabled checks with `wzaiac_enable_update_checks`, turn them back on or install manually from the releases page. |
| "The sign-in expired. Start again." | A sign-in is valid for 15 minutes with ChatGPT and 30 minutes with Grok. Choose **Try again** to start a new one. |
| "The sign-in was declined." (Grok) | You chose to deny access on xAI's page. Choose **Try again** and approve. |
| The code on xAI's page does not match the dialog (Grok) | Each attempt has its own code, so the xAI page is from an earlier attempt. Close it, choose **Try again** and use the page that opens. |
| "Paste the full address from your browser" | The ChatGPT dialog needs the whole address the browser was sent to, starting with `http://127.0.0.1`, not just part of it. |
| "That address does not belong to this sign-in" | The pasted address came from an older or different sign-in attempt. Start again and use the address from the latest one. |
| "OpenAI did not grant ChatGPT plan usage" | Choose the intended workspace and allow plan usage when prompted. For Business, ask your admin to check app permissions and workspace limits. See [OpenAI’s plan usage guide](https://help.openai.com/en/articles/20001542-using-your-chatgpt-plan-in-other-apps-and-sites). |
| ChatGPT keeps reconnecting to the old workspace | Choose **Switch workspace**, not a regular reconnect. If you do not see the button, check that the plugin is version 1.1.0 or later. A site that has never signed in can use **Sign in with ChatGPT** and select the workspace during setup. |
| ChatGPT requests fail with a usage limit | Usage counts against your ChatGPT plan's limits, which are shared with your other apps. Wait for the limit to reset. |
| "Your … session has expired or was revoked" | The provider rejected the stored sign-in. Sign in again from Settings → Connectors. |
| Account shows as disconnected after changing `wp-config.php` | The encryption key comes from `AUTH_KEY` and `AUTH_SALT`. If they changed, the stored tokens can no longer be read. Sign in again. |
| Grok signs in but generation fails | Some plans can sign in but are refused by the xAI API. Use an account with SuperGrok or X Premium. |
| "Timed out waiting for a token refresh" | Another request held the refresh lock for too long. Try again. |
| ChatGPT disconnect notice says revocation was not confirmed | WordPress has removed its local connection. Follow **Manage access in ChatGPT settings** in the notice and remove access for this site. The link is only shown when revocation was not confirmed. |
| Grok disconnect notice says revocation was not confirmed | WordPress has removed its local connection. In your xAI account security settings, check **Connected apps** for the **Grok Build** entry. |

## Still Stuck?

Open an issue on [GitHub](https://github.com/WebberZone/webberzone-ai-account-connector/issues) with your WordPress and PHP versions and the message you see.
