/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      fontFamily: {
        inter: ['Inter', 'sans-serif'],
        satoshi: ['Satoshi', 'Inter', 'sans-serif'],
      },
      colors: {
        bg: {
          DEFAULT: '#070B14',
          secondary: '#0D1320',
          sidebar: '#0A0F1C',
        },
        card: {
          DEFAULT: '#121826',
          hover: '#182235',
        },
        accent: {
          blue: '#7C9DFF',
          violet: '#7B61FF',
          cyan: '#4FD1FF',
          green: '#22C55E',
          red: '#EF4444',
          orange: '#F59E0B',
        },
        text: {
          primary: '#F5F7FF',
          secondary: '#94A3B8',
          muted: '#64748B',
        },
        border: {
          DEFAULT: 'rgba(255,255,255,0.08)',
          strong: 'rgba(255,255,255,0.15)',
        },
      },
      backgroundImage: {
        'card-gradient': 'linear-gradient(135deg, #121826 0%, #182235 100%)',
        'blue-glow': 'radial-gradient(ellipse at center, rgba(124,157,255,0.15) 0%, transparent 70%)',
        'violet-glow': 'radial-gradient(ellipse at center, rgba(123,97,255,0.15) 0%, transparent 70%)',
        'hero-gradient': 'linear-gradient(135deg, #0D1320 0%, #0A0F1C 50%, #070B14 100%)',
        'sidebar-active': 'linear-gradient(90deg, rgba(124,157,255,0.15) 0%, rgba(124,157,255,0.05) 100%)',
        'btn-primary': 'linear-gradient(135deg, #7B61FF 0%, #7C9DFF 100%)',
      },
      boxShadow: {
        'glow-blue': '0 0 20px rgba(124,157,255,0.2)',
        'glow-violet': '0 0 20px rgba(123,97,255,0.2)',
        'glow-cyan': '0 0 20px rgba(79,209,255,0.2)',
        'card': '0 4px 24px rgba(0,0,0,0.4)',
        'card-hover': '0 8px 40px rgba(0,0,0,0.6)',
      },
      borderRadius: {
        '2xl': '1rem',
        '3xl': '1.5rem',
      },
      animation: {
        'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
        'glow': 'glow 2s ease-in-out infinite alternate',
        'float': 'float 6s ease-in-out infinite',
        'slide-in': 'slideIn 0.3s ease-out',
        'fade-in': 'fadeIn 0.4s ease-out',
      },
      keyframes: {
        glow: {
          '0%': { boxShadow: '0 0 10px rgba(124,157,255,0.2)' },
          '100%': { boxShadow: '0 0 30px rgba(124,157,255,0.5)' },
        },
        float: {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%': { transform: 'translateY(-10px)' },
        },
        slideIn: {
          '0%': { transform: 'translateX(-10px)', opacity: '0' },
          '100%': { transform: 'translateX(0)', opacity: '1' },
        },
        fadeIn: {
          '0%': { opacity: '0', transform: 'translateY(8px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
      },
    },
  },
  plugins: [],
  safelist: [
    // Sizing
    { pattern: /^(w|h|min-w|min-h|max-w|max-h)-(0|px|0\.5|1|1\.5|2|2\.5|3|3\.5|4|5|6|7|8|9|10|11|12|14|16|18|20|24|28|32|36|40|44|48|52|56|60|64|72|80|96|full|screen|auto)$/ },
    // Spacing
    { pattern: /^(p|px|py|pt|pr|pb|pl|m|mx|my|mt|mr|mb|ml)-(0|px|0\.5|1|1\.5|2|2\.5|3|3\.5|4|5|6|7|8|9|10|11|12|14|16|20|24|28|32|36|40|44|48)$/ },
    // Gap
    { pattern: /^gap-(0|px|1|1\.5|2|2\.5|3|3\.5|4|5|6|7|8|10|12)$/ },
    // Typography
    { pattern: /^text-(xs|sm|base|lg|xl|2xl|3xl|4xl|5xl|6xl)$/ },
    { pattern: /^font-(thin|light|normal|medium|semibold|bold|extrabold|black)$/ },
    // Grid / Flex
    { pattern: /^(grid-cols|col-span)-(1|2|3|4|5|6|7|8|9|10|11|12)$/ },
    { pattern: /^(flex|items|justify|self|gap|space)-.+$/ },
    // Colors & opacity
    { pattern: /^(bg|text|border|ring)-(accent|text|bg|card|border)-.+$/ },
    { pattern: /^opacity-(0|5|10|20|25|30|40|50|60|70|75|80|90|100)$/ },
    // Border radius
    { pattern: /^rounded(-.*)?$/ },
    // Position
    { pattern: /^(absolute|relative|fixed|sticky|inset|top|right|bottom|left)(-.*)?$/ },
    // Display
    'block','inline-block','inline','flex','inline-flex','grid','hidden',
    // Overflow
    'overflow-hidden','overflow-auto','overflow-x-auto',
    // Cursor
    'cursor-pointer','cursor-grab','cursor-grabbing','cursor-not-allowed',
    // Line clamp
    'truncate','line-clamp-1','line-clamp-2',
    // Transitions
    { pattern: /^(transition|duration|ease|delay)(-.*)?$/ },
    // Transform
    { pattern: /^(transform|translate|rotate|scale|skew)(-.*)?$/ },
    // Z-index
    { pattern: /^z-(0|10|20|30|40|50|100|9999)$/ },
    // Leading, tracking
    { pattern: /^(leading|tracking)-.+$/ },
    // Shadow
    { pattern: /^shadow(-.*)?$/ },
    // Min/max heights for layout
    'min-h-screen','min-h-full','max-w-sm','max-w-md','max-w-lg','max-w-xl','max-w-xs',
    // Aspect ratio
    'aspect-square','aspect-video',
    // Space between
    { pattern: /^space-(x|y)-(1|2|3|4|5|6|8|10|12)$/ },
    // Divide
    { pattern: /^divide(.*)$/ },
  ],
}
