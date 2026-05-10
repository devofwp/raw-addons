import { useState, useEffect, useRef } from '@wordpress/element';
import { HexColorPicker } from 'react-colorful';
import { X } from 'lucide-react';

const PRESET_COLORS = [
	'#16a34a',
	'#2563EB',
	'#e11d2a',
	'#F59E0B',
	'#7C3AED',
	'#111827',
];

const ColorPicker = ({ id, value = '', onChange }) => {
	const [isOpen, setIsOpen] = useState(false);
	const [inputValue, setInputValue] = useState(value);
	const wrapperRef = useRef(null);

	useEffect(() => {
		setInputValue(value);
	}, [value]);

	useEffect(() => {
		const handleClickOutside = (e) => {
			if (wrapperRef.current && !wrapperRef.current.contains(e.target)) {
				setIsOpen(false);
			}
		};
		document.addEventListener('mousedown', handleClickOutside);
		return () =>
			document.removeEventListener('mousedown', handleClickOutside);
	}, []);

	const handlePickerChange = (color) => {
		setInputValue(color);
		onChange(color);
	};

	const handleTextChange = (e) => {
		const val = e.target.value;
		setInputValue(val);
		if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
			onChange(val);
		}
	};

	const handleClear = () => {
		setInputValue('');
		onChange('');
	};

	const handlePresetClick = (color) => {
		setInputValue(color);
		onChange(color);
	};

	const normalizedValue = (value || '').toUpperCase();

	return (
		<div ref={wrapperRef} className="relative inline-block" id={id}>
			<div className="flex items-center gap-4">
				<div
					className="rawadd-color-pill"
					style={{ '--swatch-color': value || 'transparent' }}
				>
					<button
						type="button"
						onClick={() => setIsOpen(!isOpen)}
						className="rawadd-color-swatch"
						aria-label="Pick color"
					/>
					<input
						type="text"
						value={inputValue.toUpperCase()}
						onChange={handleTextChange}
						placeholder="#000000"
						className="rawadd-color-input"
						maxLength={7}
					/>
					{value && (
						<button
							type="button"
							onClick={handleClear}
							className="rawadd-color-clear"
							aria-label="Clear color"
						>
							<X size={14} />
						</button>
					)}
				</div>

				<div className="flex items-center gap-2">
					{PRESET_COLORS.map((preset) => {
						const isActive = normalizedValue === preset.toUpperCase();
						return (
							<button
								key={preset}
								type="button"
								onClick={() => handlePresetClick(preset)}
								className={`rawadd-color-preset ${isActive ? 'rawadd-color-preset-active' : ''}`}
								style={{ '--preset-color': preset }}
								aria-label={`Select ${preset}`}
							/>
						);
					})}
				</div>
			</div>

			{isOpen && (
				<div className="absolute z-50 mt-2 bg-white rounded-xl border border-border shadow-lg p-3">
					<HexColorPicker
						color={value || '#000000'}
						onChange={handlePickerChange}
					/>
				</div>
			)}
		</div>
	);
};

export default ColorPicker;
