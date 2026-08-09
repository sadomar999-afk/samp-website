# WTLS Clone Beta v0.1 community portal

PHP portal for the freeroam server (inspired by classic SA-MP community portals).

## Run

Double-click **`start-demo.bat`** (uses XAMPP PHP if present).

Or manually:

```powershell
cd "C:\Users\Administrator\Desktop\SAMP (Server Files)\website\public"
C:\xampp\php\php.exe -S localhost:8080
```

Open http://localhost:8080/

Import both:
- `sql/schema.sql` (shop)
- `sql/portal.sql` (news, forums, shoutbox, polls, blogs, media)

`config.php` uses the same MySQL as the SA-MP gamemode.

## Sections

| Area | Pages |
|------|--------|
| Home | Contests, news, activity, servers, shoutbox, why-play |
| Content | News, Videos, Screenshots, Games |
| Game servers | List, Download, Contests, Playing now, Leaderboards, Chat, Map, Guide |
| Forums | Categories, topics, replies |
| Community | Users, Blogs, Polls |
| Shop | Shop + cart + Tokens |
| Account | Register, Login, Profile, Linked accounts, Settings, Notifications |
| Help | Linking, Premium, FAQ, Support, About, Terms, Privacy, Claims, Admin apply |

## Notes

This is a **lookalike portal for your freeroam server**, not a 1:1 scrape of their private backend (multi-server live queries, full media CDN, Teamspeak widgets, etc.). Those can be added later on top of this structure.
