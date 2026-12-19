<?php /** Inline SVG sprite: botanicals + UI icons. */ ?>
<svg xmlns="http://www.w3.org/2000/svg" style="position:absolute;width:0;height:0;overflow:hidden" aria-hidden="true">
	<defs>
		<linearGradient id="sb-leaf-g" x1="0" y1="0" x2="1" y2="1">
			<stop offset="0" stop-color="#c0d95c"/><stop offset="1" stop-color="#6f9a2f"/>
		</linearGradient>
		<linearGradient id="sb-leaf-d" x1="0" y1="0" x2="1" y2="1">
			<stop offset="0" stop-color="#3b7a47"/><stop offset="1" stop-color="#1c472a"/>
		</linearGradient>
	</defs>

	<!-- botanicals -->
	<symbol id="b-leaf" viewBox="0 0 100 160"><path d="M50 4C14 40 4 92 50 156c46-64 36-116 0-152Z" fill="url(#sb-leaf-g)"/><path d="M50 18v132" stroke="#1c472a" stroke-opacity=".28" stroke-width="2.4" fill="none" stroke-linecap="round"/><path d="M50 52 30 70M50 78 26 98M50 104 32 122M50 52l20 18M50 78l24 20M50 104l18 18" stroke="#1c472a" stroke-opacity=".18" stroke-width="2" fill="none" stroke-linecap="round"/></symbol>
	<symbol id="b-leaf-d" viewBox="0 0 100 160"><path d="M50 4C14 40 4 92 50 156c46-64 36-116 0-152Z" fill="url(#sb-leaf-d)"/><path d="M50 18v132" stroke="#eaD8b6" stroke-opacity=".35" stroke-width="2.4" fill="none" stroke-linecap="round"/><path d="M50 52 30 70M50 78 26 98M50 104 32 122M50 52l20 18M50 78l24 20M50 104l18 18" stroke="#eaD8b6" stroke-opacity=".22" stroke-width="2" fill="none" stroke-linecap="round"/></symbol>
	<symbol id="b-petal" viewBox="0 0 100 120"><path d="M50 4C92 30 100 84 50 116 0 84 8 30 50 4Z" fill="#eed9ad"/><path d="M50 4C70 40 66 84 50 116" stroke="#c9ae7a" stroke-opacity=".45" stroke-width="2" fill="none"/></symbol>
	<symbol id="b-sprig" viewBox="0 0 160 240"><path d="M80 236C80 160 84 90 96 6" stroke="#1c472a" stroke-width="3" fill="none" stroke-linecap="round"/><g fill="url(#sb-leaf-g)"><path d="M82 200C48 192 30 164 28 134c36 4 56 30 54 66Z"/><path d="M84 160c34-8 54-34 56-64-36 4-58 28-56 64Z"/><path d="M86 122C54 114 38 90 36 64c34 4 52 26 50 58Z"/><path d="M90 84c28-8 44-30 46-54-30 4-48 24-46 54Z"/><path d="M94 44C80 34 74 20 74 4c18 6 26 18 20 40Z"/></g></symbol>
	<symbol id="b-dot" viewBox="0 0 20 20"><circle cx="10" cy="10" r="8" fill="#c0d95c"/></symbol>

	<!-- scene botanicals (floating layers) -->
	<defs>
		<radialGradient id="sb-g-mint" cx=".35" cy=".3" r=".9"><stop offset="0" stop-color="#9fd05a"/><stop offset=".6" stop-color="#4f9a3a"/><stop offset="1" stop-color="#256b32"/></radialGradient>
		<linearGradient id="sb-g-mint2" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#7bbd4a"/><stop offset="1" stop-color="#1f5d2c"/></linearGradient>
		<radialGradient id="sb-g-rose" cx=".4" cy=".25" r=".95"><stop offset="0" stop-color="#ffd7d6"/><stop offset=".55" stop-color="#f0a1a4"/><stop offset="1" stop-color="#cf6f7f"/></radialGradient>
		<radialGradient id="sb-g-cit" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#ffd78a"/><stop offset=".7" stop-color="#ffb347"/><stop offset="1" stop-color="#f08a1c"/></radialGradient>
		<radialGradient id="sb-g-spark" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#fff"/><stop offset=".4" stop-color="#fff6c8" stop-opacity=".9"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
	</defs>
	<symbol id="b-mint" viewBox="0 0 120 150"><path d="M60 4C16 30-2 84 18 120c10 18 28 28 42 28s32-10 42-28C122 84 104 30 60 4Z" fill="url(#sb-g-mint)"/><path d="M60 10v136" stroke="#e8f6c8" stroke-opacity=".55" stroke-width="3" fill="none" stroke-linecap="round"/><path d="M60 40 34 62M60 66 28 92M60 94 36 116M60 40l26 22M60 66l32 26M60 94l24 22" stroke="#e8f6c8" stroke-opacity=".32" stroke-width="2.2" fill="none" stroke-linecap="round"/><path d="M60 4C16 30-2 84 18 120c4 8 10 14 16 19C14 96 26 40 60 4Z" fill="#fff" fill-opacity=".14"/></symbol>
	<symbol id="b-mint2" viewBox="0 0 120 150"><path d="M60 4C20 34 6 88 28 128c8 14 20 20 32 20s24-6 32-20c22-40 8-94-32-124Z" fill="url(#sb-g-mint2)"/><path d="M60 12v132" stroke="#d6efb0" stroke-opacity=".5" stroke-width="3" fill="none" stroke-linecap="round"/><path d="M60 46 38 64M60 76 34 98M60 104 42 122M60 46l22 18M60 76l26 22M60 104l18 18" stroke="#d6efb0" stroke-opacity=".28" stroke-width="2" fill="none" stroke-linecap="round"/></symbol>
	<symbol id="b-rose" viewBox="0 0 110 130"><path d="M55 4C100 24 112 80 82 112c-12 12-24 16-27 16s-15-4-27-16C-2 80 10 24 55 4Z" fill="url(#sb-g-rose)"/><path d="M55 8c-12 34-10 76 0 118" stroke="#fff" stroke-opacity=".35" stroke-width="2.4" fill="none"/><path d="M55 4C100 24 112 80 82 112 112 70 96 28 55 4Z" fill="#fff" fill-opacity=".16"/></symbol>
	<symbol id="b-citrus" viewBox="0 0 120 120"><circle cx="60" cy="60" r="56" fill="#f6a52b"/><circle cx="60" cy="60" r="50" fill="#fff3d6"/><circle cx="60" cy="60" r="45" fill="url(#sb-g-cit)"/><g stroke="#fff3d6" stroke-width="3.2" stroke-linecap="round"><path d="M60 60V18M60 60l30-30M60 60h42M60 60l30 30M60 60v42M60 60 30 90M60 60H18M60 60 30 30"/></g><circle cx="60" cy="60" r="5" fill="#fff3d6"/><g fill="#fff" fill-opacity=".35"><circle cx="40" cy="38" r="5"/><circle cx="82" cy="50" r="3.5"/><circle cx="72" cy="86" r="4"/></g></symbol>
	<symbol id="b-spark" viewBox="0 0 40 40"><circle cx="20" cy="20" r="20" fill="url(#sb-g-spark)"/><path d="M20 4c1 9 3 13 16 16-13 3-15 7-16 16-1-9-3-13-16-16 13-3 15-7 16-16Z" fill="#fff"/></symbol>
	<symbol id="b-seed" viewBox="0 0 30 50"><path d="M15 2C3 14 1 34 15 48c14-14 12-34 0-46Z" fill="#d9b66a"/><path d="M15 6v38" stroke="#fff" stroke-opacity=".4" stroke-width="2"/></symbol>

	<!-- icons -->
	<symbol id="i-bag" viewBox="0 0 24 24"><path d="M5 8h14l-1 12H6L5 8Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></symbol>
	<symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m16 16 4.5 4.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></symbol>
	<symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8.5" r="3.7" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M4.5 20c.7-4 3.7-6 7.5-6s6.8 2 7.5 6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></symbol>
	<symbol id="i-heart" viewBox="0 0 24 24"><path d="M12 20s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.4a4.3 4.3 0 0 1 7.5 2.4C19.5 15.4 12 20 12 20Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></symbol>
	<symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14m-5-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
	<symbol id="i-arrow-l" viewBox="0 0 24 24"><path d="M19 12H5m5-6-6 6 6 6" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></symbol>
	<symbol id="i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></symbol>
	<symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
	<symbol id="i-minus" viewBox="0 0 24 24"><path d="M5 12h14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></symbol>
	<symbol id="i-leaf" viewBox="0 0 24 24"><path d="M5 19C4 11 9 5 20 4c0 10-5 16-13 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M5 19c3-5 6-8 10-10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></symbol>
	<symbol id="i-drop" viewBox="0 0 24 24"><path d="M12 3.5c3.6 4.3 6 7.3 6 10.5a6 6 0 0 1-12 0c0-3.2 2.4-6.2 6-10.5Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></symbol>
	<symbol id="i-flask" viewBox="0 0 24 24"><path d="M9.5 3.5h5M10.5 3.5v6L5 19a1.5 1.5 0 0 0 1.3 2.2h11.4A1.5 1.5 0 0 0 19 19l-5.5-9.5v-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round"/><path d="M7.7 15h8.6" stroke="currentColor" stroke-width="1.6"/></symbol>
	<symbol id="i-sparkle" viewBox="0 0 24 24"><path d="M12 3c.8 4.6 2.4 6.2 7 7-4.6.8-6.2 2.4-7 7-.8-4.6-2.4-6.2-7-7 4.6-.8 6.2-2.4 7-7Z" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></symbol>
	<symbol id="i-truck" viewBox="0 0 24 24"><path d="M3 6.5h11v9H3zM14 10h4l3 3v2.5h-7" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="7.5" cy="17.5" r="1.8" fill="#fff" stroke="currentColor" stroke-width="1.6"/><circle cx="17" cy="17.5" r="1.8" fill="#fff" stroke="currentColor" stroke-width="1.6"/></symbol>
	<symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3 5 6v5.5c0 4.4 2.9 7.7 7 9.5 4.1-1.8 7-5.1 7-9.5V6l-7-3Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m9 12 2.2 2.2L15.3 10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></symbol>
	<symbol id="i-phone" viewBox="0 0 24 24"><path d="M6.5 3.5h3l1.5 4-2 1.5a11 11 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2 2A15.5 15.5 0 0 1 4.5 5.5a2 2 0 0 1 2-2Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></symbol>
	<symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s6.5-5.6 6.5-11a6.5 6.5 0 0 0-13 0C5.5 15.4 12 21 12 21Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.3" fill="none" stroke="currentColor" stroke-width="1.6"/></symbol>
	<symbol id="i-quote" viewBox="0 0 32 24"><path d="M0 24V14.5C0 6 4 1.2 12 0l1 3.2C8.6 4.6 7 7 6.8 10H13v14H0Zm19 0V14.5C19 6 23 1.2 31 0l1 3.2c-4.4 1.4-6 3.8-6.2 6.8H32v14H19Z" fill="currentColor"/></symbol>
	<symbol id="i-star" viewBox="0 0 24 24"><path d="m12 3 2.7 5.8 6.3.7-4.7 4.3 1.3 6.2L12 16.8 6.4 20l1.3-6.2L3 9.5l6.3-.7L12 3Z" fill="currentColor"/></symbol>
	<symbol id="i-insta" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="3.8" fill="none" stroke="currentColor" stroke-width="1.6"/><circle cx="17" cy="7" r="1" fill="currentColor"/></symbol>
	<symbol id="i-whatsapp" viewBox="0 0 24 24"><path d="M4 20l1.2-4.1A8 8 0 1 1 8.2 19L4 20Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9.2 8.6c.3 2.4 2.7 4.8 5.2 5.3l1-1.2-1.7-1-.8.6a3.6 3.6 0 0 1-1.7-1.7l.6-.8-1-1.7-1.6.5Z" fill="currentColor"/></symbol>
</svg>
