---
name: Modern Heritage & Eco-Adventure
colors:
  surface: '#fff8f5'
  surface-dim: '#fbd1bb'
  surface-bright: '#fff8f5'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#fff1eb'
  surface-container: '#ffeadf'
  surface-container-high: '#ffe3d4'
  surface-container-highest: '#ffdbc9'
  on-surface: '#2c1609'
  on-surface-variant: '#41493d'
  inverse-surface: '#442b1c'
  inverse-on-surface: '#ffede5'
  outline: '#717a6c'
  outline-variant: '#c1c9ba'
  surface-tint: '#306b27'
  primary: '#2a6522'
  on-primary: '#ffffff'
  primary-container: '#437f38'
  on-primary-container: '#e6ffda'
  inverse-primary: '#96d785'
  secondary: '#944a00'
  on-secondary: '#ffffff'
  secondary-container: '#fc8f34'
  on-secondary-container: '#663100'
  tertiary: '#005c99'
  on-tertiary: '#ffffff'
  tertiary-container: '#1b75bc'
  on-tertiary-container: '#f4f7ff'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#b1f49e'
  primary-fixed-dim: '#96d785'
  on-primary-fixed: '#002200'
  on-primary-fixed-variant: '#155210'
  secondary-fixed: '#ffdcc5'
  secondary-fixed-dim: '#ffb783'
  on-secondary-fixed: '#301400'
  on-secondary-fixed-variant: '#713700'
  tertiary-fixed: '#d1e4ff'
  tertiary-fixed-dim: '#9dcaff'
  on-tertiary-fixed: '#001d35'
  on-tertiary-fixed-variant: '#00497c'
  background: '#fff8f5'
  on-background: '#2c1609'
  surface-variant: '#ffdbc9'
  background-cream: '#FAF9F6'
  status-success: '#2ECC71'
  status-warning: '#F1C40F'
  status-danger: '#E74C3C'
  traffic-heavy: '#C0392B'
  traffic-moderate: '#D35400'
  traffic-clear: '#27AE60'
typography:
  headline-xl:
    fontFamily: Plus Jakarta Sans
    fontSize: 40px
    fontWeight: '800'
    lineHeight: 48px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Plus Jakarta Sans
    fontSize: 32px
    fontWeight: '700'
    lineHeight: 40px
    letterSpacing: -0.01em
  headline-lg-mobile:
    fontFamily: Plus Jakarta Sans
    fontSize: 28px
    fontWeight: '700'
    lineHeight: 36px
  headline-md:
    fontFamily: Plus Jakarta Sans
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Hanken Grotesk
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Hanken Grotesk
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-md:
    fontFamily: Work Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: Work Sans
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
    letterSpacing: 0.04em
  data-mono:
    fontFamily: JetBrains Mono
    fontSize: 14px
    fontWeight: '500'
    lineHeight: 20px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base-unit: 4px
  gutter: 16px
  margin-mobile: 20px
  margin-desktop: 64px
  stack-sm: 8px
  stack-md: 16px
  stack-lg: 32px
---

## Brand & Style

The design system is built on the intersection of **Modern Heritage** and **Eco-Adventure**. It honors the deep-rooted cultural identity of Tegal—from the warmth of *Teh Poci* to the artistry of *Batik Tegalan*—while providing a high-tech, reliable utility for modern travelers.

The visual style is **Corporate / Modern** with a **Tactile** edge. It prioritizes functional clarity for "on-the-go" transit users while using organic shapes and earthy tones to evoke the natural beauty of the Guci highlands and the Northern coast. The UI should feel like a professional concierge: dependable, knowledgeable, and inviting.

**Core Principles:**
- **Local Pride:** Use authentic imagery and iconography inspired by local landmarks (Gedung SCS, Pantai Alam Indah).
- **Adaptive Density:** High-information density for transit and planning; generous whitespace for discovery and virtual tours.
- **Dynamic Reliability:** Real-time feedback (traffic, weather, booking status) delivered through crisp, legible interfaces.

## Colors

The palette is derived directly from the regional landscape. **Forest Green** represents the highlands of Guci and agricultural heritage, acting as the primary anchor for navigation and brand identity. **Amber Orange** serves as the primary accent for calls-to-action, reflecting the warmth of local hospitality and sunset over the Java Sea. **Ocean Blue** is utilized specifically for coastal tourism, water-based activities, and real-time transit updates.

The background uses **Warm Cream** instead of pure white to reduce eye strain during outdoor use and to provide a "paper-like" tactile quality. **Earthy Dark Brown** replaces standard black for typography to maintain a soft, organic connection to the brand's heritage roots.

**Semantic Usage:**
- **Primary Green:** Main buttons, active navigation states, eco-tourism markers.
- **Amber Orange:** Booking CTAs, "Instant Pick-up" alerts, highlighted features.
- **Ocean Blue:** Connectivity status, coastal listings, transit mode toggles.
- **Traffic Tones:** Specific colors reserved for the Guci Integrated Map to indicate road congestion levels.

## Typography

The typographic system balances "character" with "utility." **Plus Jakarta Sans** is used for headlines, providing a friendly, modern, and slightly rounded geometric feel that aligns with the brand's welcoming personality. 

For body text, **Hanken Grotesk** offers exceptional legibility at small sizes, crucial for reading destination descriptions or itinerary details on the go. **Work Sans** is reserved for labels and UI elements, providing a professional, grounded feel for functional data. **JetBrains Mono** is used sparingly for technical data like SKU numbers, voucher codes, and ticket IDs to ensure distinct readability.

**Hierarchy Guidelines:**
- Use **Headline XL** for major section entries (Wisata, Kuliner).
- Use **Label SM** in all-caps for the slogan "TEMUKAN • RENCANAKAN • JELAJAHI" to maintain institutional authority.
- Ensure high contrast between Earthy Dark Brown text and the Warm Cream background for WCAG accessibility.

## Layout & Spacing

The design system utilizes a **12-column fluid grid** for desktop and a **4-column grid** for mobile. The layout is heavily card-based to facilitate modular content discovery.

**Layout Modes:**
- **Standard Mode:** Focused on exploration. Uses `stack-lg` spacing to create an editorial feel, allowing high-quality photography and 360° tours to breathe.
- **Transit Mode:** Activated when the user is moving. Spacing tightens to `stack-sm` to maximize information density. Buttons are enlarged for easy tapping in high-vibration environments (vehicles).
- **Map View:** A "No Grid" contextual layout where widgets float over a base map layer, adhering to a 16px safe-area margin from the screen edges.

**Breakpoints:**
- **Mobile:** 0 - 599px (Single column lists, full-width cards).
- **Tablet:** 600 - 1023px (2-column grids for listings).
- **Desktop:** 1024px+ (Multi-column grids with fixed sidebar for AI Planner/Filters).

## Elevation & Depth

Hierarchy is established using **Tonal Layers** combined with **Ambient Shadows**. Surfaces should feel like "stacked cards" rather than flat digital elements.

- **Base Layer:** The `background-cream` surface.
- **Card Layer:** White surfaces with a very soft, diffused shadow (0px 4px 20px, 5% opacity of `neutral_color_hex`) to indicate interactivity.
- **Floating Layer:** Floating Action Buttons (FABs) and real-time weather widgets use a more pronounced shadow with a subtle Primary Green tint to draw immediate attention.
- **Interactive States:** On hover or press, cards should slightly lift (increase shadow spread) or gain a 2px Primary Green border, reinforcing the "Modern Heritage" tactile theme.

## Shapes

The shape language is **Organic and Rounded**, mimicking the soft curves found in the *Teh Poci* (teapot) and the location pin in the logo. 

- **Cards & Containers:** 1rem (`rounded-lg`) corner radius to feel approachable.
- **Buttons & Input Fields:** 0.5rem (`rounded-md`) for a balance of professional structure and friendliness.
- **Category Badges & Status Pills:** Full rounding (`pill-shaped`) to differentiate them from interactive buttons.
- **Map Markers:** Custom shapes that combine a standard pin with the logo's internal "mountain" or "wave" icons for specific categories.

## Components

### Buttons & CTAs
- **Primary:** Forest Green background, White text. High-contrast for "Pesan Sekarang" or "Beli Tiket."
- **Secondary:** Ocean Blue outline with Blue text. Used for "Lihat Detail" or "Simpan ke Itinerary."
- **Transit/Urgent:** Amber Orange background. Reserved exclusively for "Instant Pick-up" and "Siap Diambil" actions.

### Listing Cards
Cards must include a 16:9 image ratio, a title in `headline-md`, and a metadata row (Rating, Price, Distance). Feature badges (e.g., "Hidden Gems") are pinned to the top-right corner using a Tertiary Blue color with `label-sm` typography.

### Map Integration
The "Guci Integrated Map" uses custom overlays. Traffic levels are indicated by 4px wide glowing paths (Red/Yellow/Green). Weather widgets are semi-transparent white blurs (Glassmorphism) with high-contrast Earthy Brown text.

### Navigation
- **Mobile:** Bottom tab bar with 5 key actions: Home, Jelajahi (Map), AI Planner, Pesanan, and Profil. The **AI Planner** tab opens the "Rencanakan Perjalanan" hub — a landing page to create or choose a plan, offering two paths: *Buat dengan AI* (AI Planner form) and *Pilih Template Rute* (curated templates), plus quick access to saved itineraries.
- **Desktop:** Top persistent navigation bar with a nested "Mode Transit" toggle switch that changes the UI density system-wide.

### Form Fields
Input fields use a subtle 1px border in a lightened version of the Earthy Brown. Validation states use the Semantic Success/Danger colors. Grouping should follow the "Base + Extension" logic where specific facility toggles (Wifi, Air Panas) are grouped in organic-shaped chips.