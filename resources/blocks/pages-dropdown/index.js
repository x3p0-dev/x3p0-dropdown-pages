import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	SelectControl,
	ToggleControl,
	RangeControl
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import metadata from './block.json';

registerBlockType(metadata.name, {
	...metadata,

	edit: ({ attributes, setAttributes }) => {
		return (
			<>
				<InspectorControls>
					<PanelBody
						title={__('Pages Dropdown Settings', 'pages-dropdown-block')}
						initialOpen={true}
					>
						<TextControl
							label={__('Show Option None Text', 'pages-dropdown-block')}
							help={__('Text to show for the "none" option. Leave empty to hide.', 'pages-dropdown-block')}
							value={attributes.showOptionNone}
							onChange={(value) => setAttributes({ showOptionNone: value })}
						/>

						<TextControl
							label={__('Show Option All Text', 'pages-dropdown-block')}
							help={__('Text to show for the "all pages" option. Leave empty to hide.', 'pages-dropdown-block')}
							value={attributes.showOptionAll}
							onChange={(value) => setAttributes({ showOptionAll: value })}
						/>

						<SelectControl
							label={__('Order By', 'pages-dropdown-block')}
							value={attributes.orderBy}
							options={[
								{ label: __('Title', 'pages-dropdown-block'), value: 'post_title' },
								{ label: __('Menu Order', 'pages-dropdown-block'), value: 'menu_order' },
								{ label: __('Date', 'pages-dropdown-block'), value: 'post_date' },
								{ label: __('ID', 'pages-dropdown-block'), value: 'ID' },
								{ label: __('Author', 'pages-dropdown-block'), value: 'post_author' },
								{ label: __('Slug', 'pages-dropdown-block'), value: 'post_name' }
							]}
							onChange={(value) => setAttributes({ orderBy: value })}
						/>

						<SelectControl
							label={__('Order', 'pages-dropdown-block')}
							value={attributes.order}
							options={[
								{ label: __('Ascending', 'pages-dropdown-block'), value: 'ASC' },
								{ label: __('Descending', 'pages-dropdown-block'), value: 'DESC' }
							]}
							onChange={(value) => setAttributes({ order: value })}
						/>

						<TextControl
							label={__('Exclude Tree', 'pages-dropdown-block')}
							help={__('Comma-separated list of page IDs to exclude (including children).', 'pages-dropdown-block')}
							value={attributes.excludeTree}
							onChange={(value) => setAttributes({ excludeTree: value })}
						/>

						<ToggleControl
							label={__('Hierarchical', 'pages-dropdown-block')}
							help={__('Show pages in hierarchical order with indentation.', 'pages-dropdown-block')}
							checked={attributes.hierarchical}
							onChange={(value) => setAttributes({ hierarchical: value })}
						/>

						<RangeControl
							label={__('Depth', 'pages-dropdown-block')}
							help={__('Maximum depth of pages to show. 0 for unlimited.', 'pages-dropdown-block')}
							value={attributes.depth}
							onChange={(value) => setAttributes({ depth: value })}
							min={0}
							max={10}
						/>
					</PanelBody>
				</InspectorControls>

				<ServerSideRender
					block={metadata.name}
					attributes={attributes}
				/>
			</>
		);
	},

	save: () => null,
});
