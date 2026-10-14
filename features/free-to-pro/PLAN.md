# Free → Pro split

The free plugin registers 122 widgets; the pro plugin adds 25 of its own. This plan moves
**54** widgets from free to pro and drops 1 duplicate, which leaves **67 free / 79 pro**. That is roughly the
split Essential Addons, ElementsKit and PowerPack use: the basics and one solid widget per
family stay free; advanced variants, store/theme-builder parts, feeds and showpiece
effects go pro.

Move with `/move-to-pro` (next one), `/move-to-pro --3` (next three) or
`/move-to-pro ImageSwap` (one by name). The command ticks the box here when a move is
done and verified. Order = priority: the most valuable pro features first.

How a move works and what stays shared: see `.claude/commands/move-to-pro.md`.
Inventory of one widget: `./features/free-to-pro/inventory.sh <Class>`.

## Move to pro (in this order)

### WooCommerce — store add-ons and single-product builder parts
- [x] `ProductQuickView`
- [x] `Wishlist`
- [x] `ProductCompare`
- [x] `SideCart`
- [x] `ProductFilters`
- [x] `CartPage`
- [x] `Checkout`
- [x] `MyAccount`
- [x] `ProductData`
- [x] `ProductImages`
- [x] `ProductReviews`
- [x] `ProductTabs`
- [x] `ProductRelated`

### Theme builder — single-post parts (pro already owns the header/footer builder)
- [x] `PostTitle`
- [x] `PostContent`
- [x] `PostExcerpt`
- [x] `FeaturedImage`
- [x] `PostMeta`
- [x] `AuthorBox`
- [x] `PostComments`
- [x] `MobileMenu`

### Forms
- [x] `RegistrationForm`
- [x] `PasswordReset`

### Social feeds
- [x] `InstagramFeed`
- [x] `FacebookFeed`
- [x] `TwitterCarousel`

### Charts
- [x] `LineChart`
- [x] `PolarAreaChart`
- [x] `RadarChart`

### Pricing — advanced variants
- [x] `AdvancedPricingTable`
- [ ] `PricingTablePro`
- [ ] `AdvancedComparisonTable`

### Sliders — advanced variants
- [ ] `AdvancedSlider`
- [ ] `CreativeSlider`
- [ ] `RemoteCarousel`

### Image effects and galleries
- [ ] `ImageStackGroup`
- [ ] `ImageSwap`
- [ ] `JustifiedGrid`
- [ ] `MetroGrid`
- [ ] `PhotoStack`
- [ ] `SingleImageScroll`

### Scroll effects
- [ ] `MultiScroll`
- [ ] `ScrollSequence`
- [ ] `ScrollTabs`

### Navigation / interaction
- [ ] `OffCanvas`
- [ ] `OnePageNav`
- [ ] `LoopTab`

### Buttons, typography, misc
- [ ] `AnimatedLink`
- [ ] `SuperButton`
- [ ] `TitleTips`
- [ ] `TableOfContent`
- [ ] `AdvancedGoogleMap`
- [ ] `AgeGate`
- [ ] `LordIcon`

### Duplicate — remove from free only
- [ ] `Particals` — pro already ships its own `Particals` class (same name, also
      registered). Do not copy; diff the two, port anything the free one does better
      into the pro one, then just unregister/delete the free copy.

## Stays free (67)

| Group | Widgets |
|---|---|
| Content | SectionTitle, Button, InfoBox, ListsItem, Video, Download, LightBox, Calendly |
| Typography | AdvancedHeading, GradientHeading, FunFactor, SkillBars, Breadcrumbs, Review |
| Cards | Card, FeatureList, ListGroup, StepFlow, HoverBox, PromoBox |
| Buttons | DualButton, CreativeButton |
| Navigation | AdvancedAccordion, AdvancedTab, Countdown, HotSpot, Timeline |
| Image | FlipBox, ImageAccordion, ImageGrid, ImageHoverEffect |
| Slider | Slider, Marquee, ImageCarousel, TeamCarousel, TestimonialCarousel |
| Scroll | NewsTicker, ScrollingImage, TextScroll |
| Post / blog | PostGrid, ModernPostGrid, CategoryBlock, AjaxSearch |
| Social | Team, Testimonial, VideoIcon, SocialIcon, SocialShare, TwitterXFeed |
| Pricing | PricingTable, ComparisonTable, PriceMenu |
| Charts | BarChart, PieDoughnutChart |
| Data | DataTable, LogoGrid, SourceCode, PDFViewer |
| WooCommerce | ProductGrid, ProductCarousel, ProductCategoryGrid, ProductAddToCart, MiniCart |
| Theme | NavMenu, SiteLogo |
| Forms | LoginForm, SearchForm |

## Already pro (25, unchanged)

AdvancedDataTable, AdvancedSearch, AdvancedToggle, AnimatedCounter, AnimatedHeading,
AnimatedText, BeforeAfter, BusinessHour, ContentSwitcher, EventCalendar, HorizontalScroll,
HorizontalTimeline, ImageReveal, LoopGrid, MegaMenu, ModalPopup, ParallaxImage, Particals,
PostFlex, PostSlider, Rotation360, ScrollReveal, StickyVideo, SvgDrawing, Unfold.
