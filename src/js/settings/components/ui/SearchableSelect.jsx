import { useState, useRef, useEffect } from '@wordpress/element';
import { ChevronDown, Search, Check } from 'lucide-react';

const SearchableSelect = ({
	id,
	value,
	onChange,
	options = [],
	placeholder = 'Select...',
	searchPlaceholder = 'Search...',
	searchable = true,
}) => {
	const [isOpen, setIsOpen] = useState(false);
	const [query, setQuery] = useState('');
	const wrapperRef = useRef(null);
	const searchRef = useRef(null);

	useEffect(() => {
		const handleClickOutside = (e) => {
			if (wrapperRef.current && !wrapperRef.current.contains(e.target)) {
				setIsOpen(false);
			}
		};
		document.addEventListener('mousedown', handleClickOutside);
		return () => document.removeEventListener('mousedown', handleClickOutside);
	}, []);

	useEffect(() => {
		if (isOpen && searchable && searchRef.current) {
			searchRef.current.focus();
		}
	}, [isOpen, searchable]);

	const filtered = query
		? options.filter((o) => o.label.toLowerCase().includes(query.toLowerCase()))
		: options;

	const selected = options.find((o) => o.value === value);

	return (
		<div ref={wrapperRef} className="ra-select" id={id}>
			<button
				type="button"
				onClick={() => setIsOpen(!isOpen)}
				className={`ra-select-trigger ${isOpen ? 'is-open' : ''}`}
				aria-haspopup="listbox"
				aria-expanded={isOpen}
			>
				<span className={selected ? 'ra-select-value' : 'ra-select-placeholder'}>
					{selected ? selected.label : placeholder}
				</span>
				<ChevronDown size={15} className="ra-select-chevron" />
			</button>

			{isOpen && (
				<div className="ra-popover ra-select-menu" role="listbox">
					{searchable && (
					<div className="p-2 border-b border-border">
						<div className="relative">
							<Search size={14} className="absolute left-2.5 top-1/2 -translate-y-1/2 text-ink-400" />
							<input
								ref={searchRef}
								type="text"
								value={query}
								onChange={(e) => setQuery(e.target.value)}
								placeholder={searchPlaceholder}
								className="!w-full !pl-8 !pr-3 !py-1.5 rounded border border-border text-sm"
							/>
						</div>
					</div>
					)}
					<div className="max-h-[200px] overflow-y-auto">
						{filtered.length === 0 ? (
							<div className="px-3 py-2 text-sm text-ink-400">No results</div>
						) : (
							filtered.map((option) => (
								<button
									key={option.value}
									type="button"
									onClick={() => {
										onChange(option.value);
										setIsOpen(false);
										setQuery('');
									}}
									role="option"
									aria-selected={option.value === value}
									className={`ra-select-option ${
										option.value === value ? 'is-selected' : ''
									}`}
								>
									{option.label}
									{option.value === value && <Check size={14} />}
								</button>
							))
						)}
					</div>
				</div>
			)}
		</div>
	);
};

export default SearchableSelect;
