export function MapBackground() {
  return (
    <svg className="absolute inset-0 w-full h-full" viewBox="0 0 320 680" preserveAspectRatio="xMidYMid slice">
      <rect width="320" height="680" fill="#E8EEF2" />
      {/* Parks */}
      <path d="M-20 120 Q60 100 140 150 T320 180 L320 250 Q200 240 100 270 T-20 280 Z" fill="#D7E8D2" />
      <path d="M200 400 Q260 380 340 420 L340 520 Q280 510 200 530 Z" fill="#D7E8D2" />
      {/* Water */}
      <path d="M-20 540 Q80 520 180 560 T340 580 L340 720 L-20 720 Z" fill="#C5DCEA" />
      {/* Roads */}
      <path d="M-20 200 L340 240" stroke="#fff" strokeWidth="14" />
      <path d="M-20 360 L340 380" stroke="#fff" strokeWidth="18" />
      <path d="M-20 480 L340 500" stroke="#fff" strokeWidth="10" />
      <path d="M80 -20 L100 720" stroke="#fff" strokeWidth="16" />
      <path d="M220 -20 L240 720" stroke="#fff" strokeWidth="12" />
      <path d="M160 -20 L170 720" stroke="#fff" strokeWidth="8" />
      {/* Road lines */}
      <path d="M-20 360 L340 380" stroke="#FFD27A" strokeWidth="2" strokeDasharray="6 6" />
      <path d="M90 -20 L110 720" stroke="#FFD27A" strokeWidth="2" strokeDasharray="6 6" />
      {/* Buildings */}
      <rect x="20" y="260" width="40" height="60" fill="#DDE3E8" />
      <rect x="120" y="270" width="30" height="50" fill="#DDE3E8" />
      <rect x="180" y="290" width="30" height="40" fill="#DDE3E8" />
      <rect x="260" y="280" width="40" height="50" fill="#DDE3E8" />
      <rect x="30" y="400" width="50" height="60" fill="#DDE3E8" />
      <rect x="120" y="410" width="30" height="50" fill="#DDE3E8" />
      <rect x="260" y="400" width="40" height="60" fill="#DDE3E8" />
    </svg>
  );
}
