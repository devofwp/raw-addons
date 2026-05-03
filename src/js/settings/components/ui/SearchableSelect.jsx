import { useState, useRef, useEffect } from '@wordpress/element';
import { ChevronDown, Search, Check } from 'lucide-react';

const SearchableSelect = ({
	id,
	value,
	onChange,
	options = [],
	placeholder = 'Select...',
	searchPlaceholder = 'Search...',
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
		if (isOpen && searchRef.current) {
			searchRef.current.focus();
		}
	}, [isOpen]);

	const filtered = query
		? options.filter((o) => o.label.toLowerCase().includes(query.toLowerCase()))
		: options;

	const selected = options.find((o) => o.value === value);

	return (
		<div ref={wrapperRef} className="relative inline-block w-full max-w-xs" id={id}>
			<button
				type="button"
				onClick={() => setIsOpen(!isOpen)}
				className="w-full flex items-center justify-between !px-3 !py-2 rounded-lg border border-border text-sm bg-white cursor-pointer text-left"
			>
				<span className={selected ? 'text-title' : 'text-ink-400'}>
					{selected ? selected.label : placeholder}
				</span>
				<ChevronDown size={14} className="text-ink-400" />
			</button>

			{isOpen && (
				<div className="absolute z-50 mt-1 w-full bg-white rounded-lg border border-border shadow-lg overflow-hidden">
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
									className={`w-full flex items-center justify-between px-3 py-2 text-left text-sm border-none cursor-pointer transition-colors ${
										option.value === value
											? 'bg-primary-soft text-primary font-medium'
											: 'text-ink-700 hover:bg-ink-50 bg-transparent'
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
