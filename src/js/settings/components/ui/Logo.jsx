/**
 * Raw Addons mark: stacked blocks forming an "R", tinted with the
 * dashboard's primary color so it follows the color setting.
 */
const Logo = ({ size = 36 }) => (
	<span
		className="ra-logo"
		style={{ width: size, height: size }}
		aria-hidden="true"
	>
		<svg viewBox="0 0 32 32" width={size * 0.6} height={size * 0.6}>
			<rect x="7" y="6" width="5" height="20" rx="2" fill="currentColor" />
			<path
				d="M14 6h5.5a6 6 0 0 1 0 12H14z"
				fill="currentColor"
				opacity=".72"
			/>
			<path
				d="M16.4 18.6h4.4L25 26h-4.4z"
				fill="currentColor"
				opacity=".45"
			/>
		</svg>
	</span>
);

export default Logo;
