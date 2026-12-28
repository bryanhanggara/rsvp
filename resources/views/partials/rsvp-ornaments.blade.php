{{-- Official Kabinet Suluh Nusa Pastel Ornaments & Celestial Sun/Moon+Cloud --}}
<svg class="orn-defs" aria-hidden="true" focusable="false">
  <defs>
    <linearGradient id="sx-pink" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#FFD1E3"/><stop offset="50%" stop-color="#FFA8C8"/><stop offset="100%" stop-color="#FF84AF"/></linearGradient>
    <linearGradient id="sx-blue" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#CDE8FF"/><stop offset="55%" stop-color="#A8D6FE"/><stop offset="100%" stop-color="#D7EFFF"/></linearGradient>
    <linearGradient id="sx-duo" x1="0.1" y1="0" x2="0.9" y2="1"><stop offset="0%" stop-color="#DDF0FF"/><stop offset="38%" stop-color="#B8DEFF"/><stop offset="70%" stop-color="#FFAFCB"/><stop offset="100%" stop-color="#FF84AF"/></linearGradient>
    <linearGradient id="sx-rim" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#ffffff" stop-opacity="0.95"/><stop offset="45%" stop-color="#ffffff" stop-opacity="0.4"/><stop offset="100%" stop-color="#ffffff" stop-opacity="0.1"/></linearGradient>
    <path id="sx-star-d" d="M 0 -44 C 4.5 -13 13 -4.5 44 0 C 13 4.5 4.5 13 0 44 C -4.5 13 -13 4.5 -44 0 C -13 -4.5 -4.5 -13 0 -44 Z"/>
    <g id="sx-fl"><rect x="-48" y="-48" width="50" height="50" rx="20"/><rect x="-2" y="-48" width="50" height="50" rx="20"/><rect x="-48" y="-2" width="50" height="50" rx="20"/><rect x="-2" y="-2" width="50" height="50" rx="20"/><rect x="-24" y="-24" width="48" height="48"/></g>
    <path id="sx-blob-d" d="M -24 32 C -40 32 -48 16 -40 4 C -46 -10 -34 -24 -16 -22 C -6 -38 18 -38 24 -20 C 38 -22 48 -6 40 6 C 48 20 36 34 22 30 C 10 38 -10 38 -24 32 Z"/>
    <linearGradient id="g-ice-l" gradientUnits="userSpaceOnUse" x1="-50" y1="-50" x2="50" y2="50"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#BFE6F7"/></linearGradient>
    <g id="arms"><rect x="-15" y="-52" width="30" height="104" rx="6"/><rect x="-15" y="-52" width="30" height="104" rx="6" transform="rotate(45)"/><rect x="-15" y="-52" width="30" height="104" rx="6" transform="rotate(90)"/><rect x="-15" y="-52" width="30" height="104" rx="6" transform="rotate(135)"/></g>
  </defs>
  <symbol id="m-spark" viewBox="-56 -56 112 112"><use href="#sx-star-d" fill="url(#sx-duo)" stroke="url(#sx-duo)" stroke-width="4" stroke-linejoin="round"/><use href="#sx-star-d" fill="none" stroke="url(#sx-rim)" stroke-width="2.2" stroke-linejoin="round"/></symbol>
  <symbol id="m-flower" viewBox="-60 -60 120 120"><use href="#sx-fl" fill="url(#sx-pink)"/></symbol>
  <symbol id="m-bolt" viewBox="-58 -58 116 116"><use href="#sx-blob-d" fill="url(#sx-blue)" stroke="url(#sx-blue)" stroke-width="3" stroke-linejoin="round"/><use href="#sx-blob-d" fill="none" stroke="url(#sx-rim)" stroke-width="2.2" stroke-linejoin="round"/></symbol>
  <symbol id="ast-ice" viewBox="-62 -62 124 124"><use href="#arms" fill="#fff" stroke="#fff" stroke-width="9" stroke-linejoin="round"/><use href="#arms" fill="url(#g-ice-l)"/></symbol>
  <symbol id="p-spark" viewBox="-56 -56 112 112"><path d="M0-50C3-10 10-3 50 0 10 3 3 10 0 50-3 10-10 3-50 0-10-3-3-10 0-50Z" fill="#FF9ACB" stroke="#fff" stroke-width="5" stroke-linejoin="round" paint-order="stroke fill"/></symbol>
  <symbol id="sky-sun-cloud" viewBox="0 0 112 72">
    <circle cx="44" cy="30" r="17" fill="#F9B24E"/>
    <circle cx="44" cy="30" r="24" fill="#F9B24E" opacity=".2"/>
    <path d="M30 56h48a12 12 0 0 0 1.4-23.9A16 16 0 0 0 49 27a13 13 0 0 0-19 29Z" fill="#FFFFFF" opacity=".92"/>
  </symbol>
  <symbol id="sky-moon-cloud" viewBox="0 0 112 72">
    <path d="M52 14a16 16 0 1 0 17 22 13 13 0 1 1-17-22Z" fill="#E2ECFF"/>
    <circle cx="76" cy="18" r="1.8" fill="#E2ECFF" opacity=".85"/>
    <circle cx="24" cy="20" r="1.4" fill="#E2ECFF" opacity=".65"/>
    <path d="M28 56h48a12 12 0 0 0 1.4-23.9A16 16 0 0 0 47 28a13 13 0 0 0-19 28Z" fill="#94A3B8" opacity=".32"/>
  </symbol>
  <symbol id="mascot-beswan" viewBox="0 0 120 120">
    <defs>
      <radialGradient id="mb-bg" cx="50%" cy="32%" r="72%">
        <stop offset="0%" stop-color="#E5F6FD"/>
        <stop offset="100%" stop-color="#F2F7FF"/>
      </radialGradient>
      <clipPath id="mb-clip"><rect x="0" y="0" width="120" height="120" rx="22"/></clipPath>
    </defs>
    <g clip-path="url(#mb-clip)">
      <rect x="0" y="0" width="120" height="120" fill="url(#mb-bg)"/>
      {{-- Soft dotted globe arc --}}
      <path d="M-8 118a74 42 0 0 1 136 0" fill="#DDF1FB" opacity=".75"/>
      <g fill="#20BCED" opacity=".45">
        <circle cx="18" cy="100" r="1.5"/><circle cx="28" cy="95" r="1.5"/><circle cx="40" cy="91" r="1.5"/>
        <circle cx="80" cy="91" r="1.5"/><circle cx="92" cy="95" r="1.5"/><circle cx="102" cy="100" r="1.5"/>
        <circle cx="24" cy="108" r="1.4"/><circle cx="36" cy="104" r="1.4"/><circle cx="84" cy="104" r="1.4"/><circle cx="96" cy="108" r="1.4"/>
      </g>
      <g fill="#F9B24E" opacity=".55">
        <circle cx="12" cy="109" r="1.5"/><circle cx="21" cy="114" r="1.3"/><circle cx="99" cy="114" r="1.3"/><circle cx="108" cy="109" r="1.5"/>
      </g>
      {{-- Ground shadow --}}
      <ellipse cx="60" cy="101" rx="24" ry="4" fill="#072499" opacity=".1"/>
      {{-- Seated base --}}
      <ellipse cx="60" cy="94" rx="24" ry="7.5" fill="#141D38"/>
      {{-- Left resting arm --}}
      <path d="M40 60 C27 65 25 81 37 83" fill="none" stroke="#18A9D9" stroke-width="11" stroke-linecap="round"/>
      <circle cx="39" cy="83" r="5.5" fill="#FAD4B6"/>
      {{-- Right waving arm --}}
      <path d="M80 61 C92 61 95 54 96 44" fill="none" stroke="#18A9D9" stroke-width="11" stroke-linecap="round"/>
      <circle cx="96" cy="41" r="5.5" fill="#FAD4B6"/>
      {{-- Torso / Sweater --}}
      <path d="M36 91 C36 62 42 54 60 54 C78 54 84 62 84 91 Z" fill="#20BCED"/>
      {{-- Chest emblem --}}
      <circle cx="60" cy="74" r="8.5" fill="#FFFFFF" opacity=".28"/>
      <path d="M60 67 C61.2 72 62 72.8 67 74 C62 75.2 61.2 76 60 81 C58.8 76 58 75.2 53 74 C58 72.8 58.8 72 60 67 Z" fill="#FFFFFF"/>
      {{-- Neck --}}
      <rect x="55" y="48" width="10" height="8" rx="4" fill="#F3BF9A"/>
      {{-- Head --}}
      <circle cx="60" cy="36" r="18.5" fill="#FAD4B6"/>
      {{-- Dark hair cap --}}
      <path d="M41.5 34 A18.5 18.5 0 0 1 78.5 34 C72 28.5 48 28.5 41.5 34 Z" fill="#141D38"/>
      {{-- Soft rosy cheeks --}}
      <circle cx="48.5" cy="41" r="2.6" fill="#FC6C9C" opacity=".28"/>
      <circle cx="71.5" cy="41" r="2.6" fill="#FC6C9C" opacity=".28"/>
      {{-- Round glasses --}}
      <circle cx="52.5" cy="37" r="6" fill="none" stroke="#141D38" stroke-width="2"/>
      <circle cx="67.5" cy="37" r="6" fill="none" stroke="#141D38" stroke-width="2"/>
      <line x1="58.5" y1="37" x2="61.5" y2="37" stroke="#141D38" stroke-width="2"/>
      {{-- Eyes --}}
      <circle cx="52.5" cy="37" r="1.9" fill="#141D38"/>
      <circle cx="67.5" cy="37" r="1.9" fill="#141D38"/>
      {{-- Smile --}}
      <path d="M55.5 45.2 Q60 49.4 64.5 45.2" fill="none" stroke="#9E3B2B" stroke-width="2" stroke-linecap="round"/>
    </g>
  </symbol>
</svg>
