<?php
if (!defined('ABSPATH')) {
	exit;
}

// This file is generated. Do not modify it manually.
return array(
	'accordion' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/accordion',
		'version' => '1.0.0',
		'title' => 'Accordion',
		'category' => 'codexa-blocks',
		'description' => 'Collapsible sections for FAQs and details, with the option to keep only one open at a time.',
		'keywords' => array(
			'accordion',
			'faq',
			'collapsible',
			'expandable',
			'toggle',
			'section',
			'details'
		),
		'textdomain' => 'codexa-blocks',
		'allowedBlocks' => array(
			'codexa-blocks/accordion-item'
		),
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'onlyOneOpen' => array(
				'type' => 'boolean',
				'default' => false
			),
			'icon' => array(
				'type' => 'string',
				'enum' => array(
					'chevron',
					'plus',
					'none'
				),
				'default' => 'chevron'
			),
			'iconPosition' => array(
				'type' => 'string',
				'enum' => array(
					'end',
					'start'
				),
				'default' => 'end'
			),
			'titleTag' => array(
				'type' => 'string',
				'enum' => array(
					'span',
					'h2',
					'h3',
					'h4',
					'h5',
					'h6'
				),
				'default' => 'span'
			),
			'titleColor' => array(
				'type' => 'string'
			),
			'titleBackground' => array(
				'type' => 'string'
			),
			'titleBorderColor' => array(
				'type' => 'string'
			),
			'titleHoverColor' => array(
				'type' => 'string'
			),
			'titleHoverBackground' => array(
				'type' => 'string'
			),
			'titleHoverBorderColor' => array(
				'type' => 'string'
			),
			'titleOpenColor' => array(
				'type' => 'string'
			),
			'titleOpenBackground' => array(
				'type' => 'string'
			),
			'titleOpenBorderColor' => array(
				'type' => 'string'
			),
			'titleBorderWidth' => array(
				'type' => 'object'
			),
			'titleBorderRadius' => array(
				'type' => 'object'
			),
			'titlePadding' => array(
				'type' => 'object'
			),
			'titleTypography' => array(
				'type' => 'object'
			),
			'iconColor' => array(
				'type' => 'string'
			),
			'contentColor' => array(
				'type' => 'string'
			),
			'contentLinkColor' => array(
				'type' => 'string'
			),
			'contentLinkHoverColor' => array(
				'type' => 'string'
			),
			'contentBackground' => array(
				'type' => 'string'
			),
			'contentBorderColor' => array(
				'type' => 'string'
			),
			'contentBorderWidth' => array(
				'type' => 'object'
			),
			'contentBorderRadius' => array(
				'type' => 'object'
			),
			'contentPadding' => array(
				'type' => 'object'
			),
			'itemGap' => array(
				'type' => 'object'
			),
			'padding' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'borderWidth' => array(
				'type' => 'object'
			),
			'borderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'dashed',
					'dotted',
					'double'
				)
			),
			'borderColor' => array(
				'type' => 'string'
			),
			'borderRadius' => array(
				'type' => 'object'
			),
			'backgroundImage' => array(
				'type' => 'object'
			),
			'backgroundPosition' => array(
				'type' => 'object'
			),
			'backgroundSize' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'auto'
				)
			),
			'backgroundRepeat' => array(
				'type' => 'string',
				'enum' => array(
					'no-repeat',
					'repeat'
				)
			),
			'backgroundAttachment' => array(
				'type' => 'string',
				'enum' => array(
					'scroll',
					'fixed'
				)
			),
			'overlayColor' => array(
				'type' => 'object'
			),
			'overlayGradient' => array(
				'type' => 'object'
			),
			'overlayOpacity' => array(
				'type' => 'object'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'providesContext' => array(
			'codexa-blocks/onlyOneOpen' => 'onlyOneOpen',
			'codexa-blocks/titleTag' => 'titleTag'
		),
		'supports' => array(
			'anchor' => true,
			'html' => false
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		)
	),
	'accordion-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/accordion-item',
		'version' => '1.0.0',
		'title' => 'Accordion Item',
		'category' => 'codexa-blocks',
		'parent' => array(
			'codexa-blocks/accordion'
		),
		'description' => 'One section of an Accordion: a title, and content that shows when the title is opened.',
		'textdomain' => 'codexa-blocks',
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'isOpen' => array(
				'type' => 'boolean',
				'default' => false
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'usesContext' => array(
			'codexa-blocks/onlyOneOpen',
			'codexa-blocks/titleTag'
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'anchor' => true
		),
		'editorScript' => 'file:./index.js'
	),
	'advanced-text' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/advanced-text',
		'version' => '1.0.0',
		'title' => 'Advanced Text',
		'category' => 'codexa-blocks',
		'description' => 'Text as a paragraph, heading or other element, with an optional icon before or after it, its own typography, colors, spacing per device and a link.',
		'keywords' => array(
			'text',
			'heading',
			'paragraph',
			'icon',
			'title'
		),
		'textdomain' => 'codexa-blocks',
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'content' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'tagName' => array(
				'type' => 'string',
				'enum' => array(
					'p',
					'h1',
					'h2',
					'h3',
					'h4',
					'h5',
					'h6',
					'div',
					'span'
				),
				'default' => 'p'
			),
			'textAlign' => array(
				'type' => 'object'
			),
			'icon' => array(
				'type' => 'string',
				'default' => 'none'
			),
			'iconPosition' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'end'
				),
				'default' => 'start'
			),
			'iconSize' => array(
				'type' => 'object'
			),
			'iconGap' => array(
				'type' => 'object'
			),
			'iconLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'typography' => array(
				'type' => 'object'
			),
			'textColor' => array(
				'type' => 'string'
			),
			'textHoverColor' => array(
				'type' => 'string'
			),
			'linkColor' => array(
				'type' => 'string'
			),
			'linkHoverColor' => array(
				'type' => 'string'
			),
			'iconColor' => array(
				'type' => 'string'
			),
			'iconHoverColor' => array(
				'type' => 'string'
			),
			'backgroundColor' => array(
				'type' => 'string'
			),
			'backgroundGradient' => array(
				'type' => 'string'
			),
			'borderWidth' => array(
				'type' => 'object'
			),
			'borderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'dashed',
					'dotted',
					'double'
				)
			),
			'borderColor' => array(
				'type' => 'string'
			),
			'borderRadius' => array(
				'type' => 'object'
			),
			'padding' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'linkPostId' => array(
				'type' => 'integer'
			),
			'linkPostType' => array(
				'type' => 'string'
			),
			'linkUrl' => array(
				'type' => 'string'
			),
			'linkAnchor' => array(
				'type' => 'string'
			),
			'linkOpensInNewTab' => array(
				'type' => 'boolean',
				'default' => false
			),
			'linkRel' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false
		),
		'example' => array(
			'attributes' => array(
				'content' => 'Free delivery on every order',
				'tagName' => 'h3',
				'icon' => 'codexa/truck'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		)
	),
	'button' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/button',
		'version' => '1.0.0',
		'title' => 'Button',
		'category' => 'codexa-blocks',
		'parent' => array(
			'codexa-blocks/buttons'
		),
		'description' => 'A button that links to a post, page or any address: a URL, an email address or a phone number.',
		'keywords' => array(
			'button',
			'link',
			'call to action',
			'cta'
		),
		'textdomain' => 'codexa-blocks',
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'text' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkPostId' => array(
				'type' => 'integer'
			),
			'linkPostType' => array(
				'type' => 'string'
			),
			'linkUrl' => array(
				'type' => 'string'
			),
			'linkAnchor' => array(
				'type' => 'string'
			),
			'linkOpensInNewTab' => array(
				'type' => 'boolean',
				'default' => false
			),
			'linkRel' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'buttonSize' => array(
				'type' => 'string',
				'enum' => array(
					'small',
					'medium',
					'large'
				),
				'default' => 'medium'
			),
			'icon' => array(
				'type' => 'string',
				'default' => 'none'
			),
			'iconPosition' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'end'
				),
				'default' => 'end'
			),
			'fullWidthOnMobile' => array(
				'type' => 'boolean',
				'default' => false
			),
			'buttonColor' => array(
				'type' => 'string'
			),
			'buttonBackground' => array(
				'type' => 'string'
			),
			'buttonBorderColor' => array(
				'type' => 'string'
			),
			'buttonHoverColor' => array(
				'type' => 'string'
			),
			'buttonHoverBackground' => array(
				'type' => 'string'
			),
			'buttonHoverBorderColor' => array(
				'type' => 'string'
			),
			'buttonBorderWidth' => array(
				'type' => 'object'
			),
			'buttonBorderRadius' => array(
				'type' => 'object'
			),
			'buttonPadding' => array(
				'type' => 'object'
			),
			'buttonTypography' => array(
				'type' => 'object'
			),
			'iconColor' => array(
				'type' => 'string'
			),
			'iconHoverColor' => array(
				'type' => 'string'
			),
			'iconSize' => array(
				'type' => 'object'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'styles' => array(
			array(
				'name' => 'fill',
				'label' => 'Fill',
				'isDefault' => true
			),
			array(
				'name' => 'outline',
				'label' => 'Outline'
			),
			array(
				'name' => 'link',
				'label' => 'Text link'
			),
			array(
				'name' => 'underline',
				'label' => 'Underline'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		)
	),
	'buttons' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/buttons',
		'version' => '1.0.0',
		'title' => 'Buttons',
		'category' => 'codexa-blocks',
		'description' => 'One or more buttons side by side, wrapping onto the next line when they don\'t fit, or one per line, per device.',
		'keywords' => array(
			'buttons',
			'button',
			'link',
			'call to action',
			'cta'
		),
		'textdomain' => 'codexa-blocks',
		'allowedBlocks' => array(
			'codexa-blocks/button'
		),
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'buttonAlign' => array(
				'type' => 'object'
			),
			'buttonLayout' => array(
				'type' => 'object'
			),
			'buttonGap' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		)
	),
	'column' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/column',
		'version' => '1.0.0',
		'title' => 'Column',
		'category' => 'codexa-blocks',
		'parent' => array(
			'codexa-blocks/row'
		),
		'description' => 'One column of a Row. Holds any blocks, with its own spacing and alignment per device, an optional link and hover effects.',
		'textdomain' => 'codexa-blocks',
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'padding' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'textAlign' => array(
				'type' => 'object'
			),
			'verticalAlignment' => array(
				'type' => 'object'
			),
			'contentAlign' => array(
				'type' => 'object'
			),
			'direction' => array(
				'type' => 'object'
			),
			'wrap' => array(
				'type' => 'boolean',
				'default' => true
			),
			'contentGap' => array(
				'type' => 'object'
			),
			'textColor' => array(
				'type' => 'string'
			),
			'linkColor' => array(
				'type' => 'string'
			),
			'linkHoverColor' => array(
				'type' => 'string'
			),
			'backgroundColor' => array(
				'type' => 'string'
			),
			'backgroundGradient' => array(
				'type' => 'string'
			),
			'borderWidth' => array(
				'type' => 'object'
			),
			'borderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'dashed',
					'dotted',
					'double'
				)
			),
			'borderColor' => array(
				'type' => 'string'
			),
			'borderRadius' => array(
				'type' => 'object'
			),
			'shadow' => array(
				'type' => 'string'
			),
			'shadowColor' => array(
				'type' => 'string'
			),
			'hoverShadow' => array(
				'type' => 'string'
			),
			'hoverShadowColor' => array(
				'type' => 'string'
			),
			'backgroundImage' => array(
				'type' => 'object'
			),
			'backgroundVideo' => array(
				'type' => 'object'
			),
			'backgroundPosition' => array(
				'type' => 'object'
			),
			'backgroundSize' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'auto'
				)
			),
			'backgroundRepeat' => array(
				'type' => 'string',
				'enum' => array(
					'no-repeat',
					'repeat'
				)
			),
			'backgroundAttachment' => array(
				'type' => 'string',
				'enum' => array(
					'scroll',
					'fixed'
				)
			),
			'overlayColor' => array(
				'type' => 'object'
			),
			'overlayGradient' => array(
				'type' => 'object'
			),
			'overlayOpacity' => array(
				'type' => 'object'
			),
			'linkPostId' => array(
				'type' => 'integer'
			),
			'linkPostType' => array(
				'type' => 'string'
			),
			'linkUrl' => array(
				'type' => 'string'
			),
			'linkAnchor' => array(
				'type' => 'string'
			),
			'linkOpensInNewTab' => array(
				'type' => 'boolean',
				'default' => false
			),
			'linkRel' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'linkLabel' => array(
				'type' => 'string'
			),
			'hoverEffects' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'hoverOverlayColor' => array(
				'type' => 'string'
			),
			'hoverOverlayOpacity' => array(
				'type' => 'number',
				'default' => 30
			),
			'hoverBorderColor' => array(
				'type' => 'string'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'inserter' => false,
			'reusable' => false,
			'layout' => array(
				'default' => array(
					'type' => 'default'
				),
				'allowEditing' => false
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		)
	),
	'count-up' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/count-up',
		'version' => '1.0.0',
		'title' => 'Count Up',
		'category' => 'codexa-blocks',
		'description' => 'An animated number that counts up when it scrolls into view, with an optional title. For stats, milestones and results.',
		'keywords' => array(
			'counter',
			'number',
			'stat',
			'statistic',
			'animated'
		),
		'textdomain' => 'codexa-blocks',
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'start' => array(
				'type' => 'number',
				'default' => 0
			),
			'end' => array(
				'type' => 'number',
				'default' => 100
			),
			'decimals' => array(
				'type' => 'number',
				'default' => 0
			),
			'prefix' => array(
				'type' => 'string',
				'default' => ''
			),
			'suffix' => array(
				'type' => 'string',
				'default' => ''
			),
			'thousandsSeparator' => array(
				'type' => 'string',
				'enum' => array(
					',',
					'.',
					' ',
					''
				),
				'default' => ','
			),
			'decimalSeparator' => array(
				'type' => 'string',
				'enum' => array(
					'.',
					','
				),
				'default' => '.'
			),
			'duration' => array(
				'type' => 'number',
				'default' => 2.5
			),
			'displayTitle' => array(
				'type' => 'boolean',
				'default' => true
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'titleTag' => array(
				'type' => 'string',
				'enum' => array(
					'div',
					'h2',
					'h3',
					'h4',
					'h5',
					'h6'
				),
				'default' => 'div'
			),
			'titlePosition' => array(
				'type' => 'string',
				'enum' => array(
					'above',
					'below'
				),
				'default' => 'below'
			),
			'textAlign' => array(
				'type' => 'object',
				'default' => array(
					'desktop' => 'center'
				)
			),
			'titleGap' => array(
				'type' => 'object'
			),
			'numberTypography' => array(
				'type' => 'object'
			),
			'titleTypography' => array(
				'type' => 'object'
			),
			'numberColor' => array(
				'type' => 'string'
			),
			'titleColor' => array(
				'type' => 'string'
			),
			'padding' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'backgroundColor' => array(
				'type' => 'string'
			),
			'backgroundGradient' => array(
				'type' => 'string'
			),
			'borderWidth' => array(
				'type' => 'object'
			),
			'borderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'dashed',
					'dotted',
					'double'
				)
			),
			'borderColor' => array(
				'type' => 'string'
			),
			'borderRadius' => array(
				'type' => 'object'
			),
			'backgroundImage' => array(
				'type' => 'object'
			),
			'backgroundPosition' => array(
				'type' => 'object'
			),
			'backgroundSize' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'auto'
				)
			),
			'backgroundRepeat' => array(
				'type' => 'string',
				'enum' => array(
					'no-repeat',
					'repeat'
				)
			),
			'backgroundAttachment' => array(
				'type' => 'string',
				'enum' => array(
					'scroll',
					'fixed'
				)
			),
			'overlayColor' => array(
				'type' => 'object'
			),
			'overlayGradient' => array(
				'type' => 'object'
			),
			'overlayOpacity' => array(
				'type' => 'object'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false
		),
		'example' => array(
			'attributes' => array(
				'end' => 1250,
				'suffix' => '+',
				'title' => 'Happy customers'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		),
		'viewScript' => 'file:./view.js'
	),
	'gallery' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/gallery',
		'version' => '1.0.0',
		'title' => 'Gallery',
		'category' => 'codexa-blocks',
		'description' => 'Images from the Media Library as a grid, masonry or carousel, with captions, links or a lightbox, and columns for every screen.',
		'keywords' => array(
			'gallery',
			'images',
			'photos',
			'grid',
			'masonry',
			'carousel',
			'slider',
			'portfolio'
		),
		'textdomain' => 'codexa-blocks',
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'type' => array(
				'type' => 'string',
				'default' => 'grid'
			),
			'typeSettings' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'images' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'columns' => array(
				'type' => 'object',
				'default' => array(
					'desktop' => 3,
					'tablet' => 2,
					'mobile' => 1
				)
			),
			'gap' => array(
				'type' => 'object'
			),
			'imageShape' => array(
				'type' => 'string',
				'enum' => array(
					'original',
					'1-1',
					'3-2',
					'4-3',
					'16-9',
					'2-3',
					'3-4'
				),
				'default' => '3-2'
			),
			'imageSize' => array(
				'type' => 'string',
				'default' => 'large'
			),
			'imageRadius' => array(
				'type' => 'object'
			),
			'imageShadow' => array(
				'type' => 'string'
			),
			'imageShadowColor' => array(
				'type' => 'string'
			),
			'imageHoverShadow' => array(
				'type' => 'string'
			),
			'imageHoverShadowColor' => array(
				'type' => 'string'
			),
			'linkTo' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'media',
					'custom',
					'lightbox'
				),
				'default' => 'none'
			),
			'lightboxCaptions' => array(
				'type' => 'boolean',
				'default' => true
			),
			'lightboxBackdropColor' => array(
				'type' => 'string'
			),
			'lightboxBackdropOpacity' => array(
				'type' => 'number'
			),
			'captions' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'below',
					'overlay'
				),
				'default' => 'below'
			),
			'captionColor' => array(
				'type' => 'string'
			),
			'captionBackground' => array(
				'type' => 'string'
			),
			'captionTypography' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'backgroundColor' => array(
				'type' => 'string'
			),
			'backgroundGradient' => array(
				'type' => 'string'
			),
			'borderWidth' => array(
				'type' => 'object'
			),
			'borderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'dashed',
					'dotted',
					'double'
				)
			),
			'borderColor' => array(
				'type' => 'string'
			),
			'borderRadius' => array(
				'type' => 'object'
			),
			'padding' => array(
				'type' => 'object'
			),
			'backgroundImage' => array(
				'type' => 'object'
			),
			'backgroundPosition' => array(
				'type' => 'object'
			),
			'backgroundSize' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'auto'
				)
			),
			'backgroundRepeat' => array(
				'type' => 'string',
				'enum' => array(
					'no-repeat',
					'repeat'
				)
			),
			'backgroundAttachment' => array(
				'type' => 'string',
				'enum' => array(
					'scroll',
					'fixed'
				)
			),
			'overlayColor' => array(
				'type' => 'object'
			),
			'overlayGradient' => array(
				'type' => 'object'
			),
			'overlayOpacity' => array(
				'type' => 'object'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		)
	),
	'icon-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/icon-list',
		'version' => '1.0.0',
		'title' => 'Icon List',
		'category' => 'codexa-blocks',
		'description' => 'A list with an icon beside each item: stacked, in columns or side by side, per device.',
		'keywords' => array(
			'list',
			'icon',
			'icons',
			'features',
			'checklist',
			'bullets'
		),
		'textdomain' => 'codexa-blocks',
		'allowedBlocks' => array(
			'codexa-blocks/icon-list-item'
		),
		'providesContext' => array(
			'codexa-blocks/iconListIcon' => 'icon'
		),
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'icon' => array(
				'type' => 'string',
				'default' => 'codexa/check'
			),
			'layout' => array(
				'type' => 'object',
				'default' => array(
					'desktop' => 'stack'
				)
			),
			'columns' => array(
				'type' => 'object'
			),
			'itemAlign' => array(
				'type' => 'object'
			),
			'iconAlign' => array(
				'type' => 'string',
				'enum' => array(
					'top',
					'center'
				),
				'default' => 'top'
			),
			'itemGap' => array(
				'type' => 'object'
			),
			'iconGap' => array(
				'type' => 'object'
			),
			'iconSize' => array(
				'type' => 'object'
			),
			'iconColor' => array(
				'type' => 'string'
			),
			'iconHoverColor' => array(
				'type' => 'string'
			),
			'divider' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'solid',
					'dashed',
					'dotted'
				),
				'default' => 'none'
			),
			'dividerColor' => array(
				'type' => 'string'
			),
			'dividerWidth' => array(
				'type' => 'object'
			),
			'itemTypography' => array(
				'type' => 'object'
			),
			'padding' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'textColor' => array(
				'type' => 'string'
			),
			'linkColor' => array(
				'type' => 'string'
			),
			'linkHoverColor' => array(
				'type' => 'string'
			),
			'backgroundColor' => array(
				'type' => 'string'
			),
			'backgroundGradient' => array(
				'type' => 'string'
			),
			'borderWidth' => array(
				'type' => 'object'
			),
			'borderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'dashed',
					'dotted',
					'double'
				)
			),
			'borderColor' => array(
				'type' => 'string'
			),
			'borderRadius' => array(
				'type' => 'object'
			),
			'backgroundImage' => array(
				'type' => 'object'
			),
			'backgroundPosition' => array(
				'type' => 'object'
			),
			'backgroundSize' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'auto'
				)
			),
			'backgroundRepeat' => array(
				'type' => 'string',
				'enum' => array(
					'no-repeat',
					'repeat'
				)
			),
			'backgroundAttachment' => array(
				'type' => 'string',
				'enum' => array(
					'scroll',
					'fixed'
				)
			),
			'overlayColor' => array(
				'type' => 'object'
			),
			'overlayGradient' => array(
				'type' => 'object'
			),
			'overlayOpacity' => array(
				'type' => 'object'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		)
	),
	'icon-list-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/icon-list-item',
		'version' => '1.0.0',
		'title' => 'Icon List Item',
		'category' => 'codexa-blocks',
		'parent' => array(
			'codexa-blocks/icon-list'
		),
		'description' => 'One item of an Icon List: its text, and its own icon or link when it needs one.',
		'keywords' => array(
			'list item',
			'icon'
		),
		'textdomain' => 'codexa-blocks',
		'usesContext' => array(
			'codexa-blocks/iconListIcon'
		),
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'text' => array(
				'type' => 'string',
				'default' => '',
				'role' => 'content'
			),
			'icon' => array(
				'type' => 'string',
				'default' => ''
			),
			'iconColor' => array(
				'type' => 'string'
			),
			'iconLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'linkPostId' => array(
				'type' => 'integer'
			),
			'linkPostType' => array(
				'type' => 'string'
			),
			'linkUrl' => array(
				'type' => 'string'
			),
			'linkAnchor' => array(
				'type' => 'string'
			),
			'linkOpensInNewTab' => array(
				'type' => 'boolean',
				'default' => false
			),
			'linkRel' => array(
				'type' => 'array',
				'default' => array(
					
				)
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'reusable' => false,
			'splitting' => true
		),
		'editorScript' => 'file:./index.js'
	),
	'posts' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/posts',
		'version' => '1.0.0',
		'title' => 'Posts',
		'category' => 'codexa-blocks',
		'description' => 'The latest posts or pages in a grid or carousel, each with its image, title, date and excerpt, filtered by category or tag.',
		'keywords' => array(
			'posts',
			'latest',
			'blog',
			'news',
			'pages',
			'grid',
			'carousel',
			'slider'
		),
		'textdomain' => 'codexa-blocks',
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'postType' => array(
				'type' => 'string',
				'default' => 'post'
			),
			'taxonomy' => array(
				'type' => 'string',
				'default' => ''
			),
			'terms' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				)
			),
			'count' => array(
				'type' => 'integer',
				'default' => 6
			),
			'orderBy' => array(
				'type' => 'string',
				'enum' => array(
					'date',
					'modified',
					'title',
					'menu_order'
				),
				'default' => 'date'
			),
			'order' => array(
				'type' => 'string',
				'enum' => array(
					'asc',
					'desc'
				),
				'default' => 'desc'
			),
			'excludeCurrent' => array(
				'type' => 'boolean',
				'default' => true
			),
			'layout' => array(
				'type' => 'string',
				'enum' => array(
					'grid',
					'carousel'
				),
				'default' => 'grid'
			),
			'carousel' => array(
				'type' => 'object'
			),
			'columns' => array(
				'type' => 'object',
				'default' => array(
					'desktop' => 3,
					'tablet' => 2,
					'mobile' => 1
				)
			),
			'gap' => array(
				'type' => 'object'
			),
			'showImage' => array(
				'type' => 'boolean',
				'default' => true
			),
			'imageShape' => array(
				'type' => 'string',
				'enum' => array(
					'original',
					'1-1',
					'3-2',
					'4-3',
					'16-9',
					'2-3',
					'3-4'
				),
				'default' => '3-2'
			),
			'imageSize' => array(
				'type' => 'string',
				'default' => 'medium_large'
			),
			'imageRadius' => array(
				'type' => 'object'
			),
			'fallbackImageId' => array(
				'type' => 'integer',
				'default' => 0
			),
			'showTitle' => array(
				'type' => 'boolean',
				'default' => true
			),
			'titleLevel' => array(
				'type' => 'string',
				'enum' => array(
					'h2',
					'h3',
					'h4',
					'h5',
					'h6'
				),
				'default' => 'h3'
			),
			'showDate' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showExcerpt' => array(
				'type' => 'boolean',
				'default' => true
			),
			'excerptLength' => array(
				'type' => 'integer',
				'default' => 20
			),
			'showReadMore' => array(
				'type' => 'boolean',
				'default' => false
			),
			'readMoreText' => array(
				'type' => 'string',
				'default' => ''
			),
			'cardBackground' => array(
				'type' => 'string'
			),
			'cardPadding' => array(
				'type' => 'object'
			),
			'contentPadding' => array(
				'type' => 'object'
			),
			'cardRadius' => array(
				'type' => 'object'
			),
			'cardShadow' => array(
				'type' => 'string'
			),
			'cardShadowColor' => array(
				'type' => 'string'
			),
			'cardHoverShadow' => array(
				'type' => 'string'
			),
			'cardHoverShadowColor' => array(
				'type' => 'string'
			),
			'titleColor' => array(
				'type' => 'string'
			),
			'titleHoverColor' => array(
				'type' => 'string'
			),
			'titleTypography' => array(
				'type' => 'object'
			),
			'dateColor' => array(
				'type' => 'string'
			),
			'dateTypography' => array(
				'type' => 'object'
			),
			'excerptColor' => array(
				'type' => 'string'
			),
			'excerptTypography' => array(
				'type' => 'object'
			),
			'readMoreStyle' => array(
				'type' => 'string',
				'enum' => array(
					'link',
					'button'
				),
				'default' => 'link'
			),
			'readMoreColor' => array(
				'type' => 'string'
			),
			'readMoreHoverColor' => array(
				'type' => 'string'
			),
			'readMoreBackground' => array(
				'type' => 'string'
			),
			'readMoreHoverBackground' => array(
				'type' => 'string'
			),
			'readMoreTypography' => array(
				'type' => 'object'
			),
			'readMorePadding' => array(
				'type' => 'object'
			),
			'readMoreRadius' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'backgroundColor' => array(
				'type' => 'string'
			),
			'backgroundGradient' => array(
				'type' => 'string'
			),
			'borderWidth' => array(
				'type' => 'object'
			),
			'borderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'dashed',
					'dotted',
					'double'
				)
			),
			'borderColor' => array(
				'type' => 'string'
			),
			'borderRadius' => array(
				'type' => 'object'
			),
			'padding' => array(
				'type' => 'object'
			),
			'backgroundImage' => array(
				'type' => 'object'
			),
			'backgroundPosition' => array(
				'type' => 'object'
			),
			'backgroundSize' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'auto'
				)
			),
			'backgroundRepeat' => array(
				'type' => 'string',
				'enum' => array(
					'no-repeat',
					'repeat'
				)
			),
			'backgroundAttachment' => array(
				'type' => 'string',
				'enum' => array(
					'scroll',
					'fixed'
				)
			),
			'overlayColor' => array(
				'type' => 'object'
			),
			'overlayGradient' => array(
				'type' => 'object'
			),
			'overlayOpacity' => array(
				'type' => 'object'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'usesContext' => array(
			'postId'
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false
		),
		'editorScript' => 'file:./index.js',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		)
	),
	'row' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/row',
		'version' => '1.0.0',
		'title' => 'Row',
		'category' => 'codexa-blocks',
		'description' => 'Columns side by side, up to six per line; more columns continue on the next line. Set how they are laid out, spaced and ordered on desktop, tablet and mobile.',
		'keywords' => array(
			'columns',
			'layout',
			'section',
			'grid'
		),
		'textdomain' => 'codexa-blocks',
		'allowedBlocks' => array(
			'codexa-blocks/column'
		),
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'columnLayout' => array(
				'type' => 'object',
				'default' => array(
					'desktop' => '1fr 1fr',
					'mobile' => '1fr'
				)
			),
			'columnFill' => array(
				'type' => 'object'
			),
			'columnGap' => array(
				'type' => 'object'
			),
			'rowGap' => array(
				'type' => 'object'
			),
			'reverse' => array(
				'type' => 'object'
			),
			'equalHeight' => array(
				'type' => 'boolean',
				'default' => false
			),
			'verticalAlignment' => array(
				'type' => 'string',
				'enum' => array(
					'top',
					'center',
					'bottom'
				),
				'default' => 'top'
			),
			'contentWidth' => array(
				'type' => 'string',
				'enum' => array(
					'wide',
					'content',
					'full',
					'custom'
				),
				'default' => 'wide'
			),
			'customContentWidth' => array(
				'type' => 'object'
			),
			'tagName' => array(
				'type' => 'string',
				'enum' => array(
					'div',
					'section',
					'header',
					'footer',
					'aside'
				),
				'default' => 'div'
			),
			'ariaLabel' => array(
				'type' => 'string'
			),
			'padding' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'minHeight' => array(
				'type' => 'object'
			),
			'textColor' => array(
				'type' => 'string'
			),
			'linkColor' => array(
				'type' => 'string'
			),
			'linkHoverColor' => array(
				'type' => 'string'
			),
			'backgroundColor' => array(
				'type' => 'string'
			),
			'backgroundGradient' => array(
				'type' => 'string'
			),
			'borderWidth' => array(
				'type' => 'object'
			),
			'borderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'dashed',
					'dotted',
					'double'
				)
			),
			'borderColor' => array(
				'type' => 'string'
			),
			'borderRadius' => array(
				'type' => 'object'
			),
			'shadow' => array(
				'type' => 'string'
			),
			'shadowColor' => array(
				'type' => 'string'
			),
			'backgroundImage' => array(
				'type' => 'object'
			),
			'backgroundVideo' => array(
				'type' => 'object'
			),
			'backgroundPosition' => array(
				'type' => 'object'
			),
			'backgroundSize' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'auto'
				)
			),
			'backgroundRepeat' => array(
				'type' => 'string',
				'enum' => array(
					'no-repeat',
					'repeat'
				)
			),
			'backgroundAttachment' => array(
				'type' => 'string',
				'enum' => array(
					'scroll',
					'fixed'
				)
			),
			'overlayColor' => array(
				'type' => 'object'
			),
			'overlayGradient' => array(
				'type' => 'object'
			),
			'overlayOpacity' => array(
				'type' => 'object'
			),
			'topDivider' => array(
				'type' => 'object'
			),
			'bottomDivider' => array(
				'type' => 'object'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'anchor' => true,
			'html' => false
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		)
	),
	'tab' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/tab',
		'version' => '1.0.0',
		'title' => 'Tab',
		'category' => 'codexa-blocks',
		'parent' => array(
			'codexa-blocks/tabs'
		),
		'description' => 'One tab of a Tabs block: its label, and the content that shows when it is selected.',
		'textdomain' => 'codexa-blocks',
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'usesContext' => array(
			'codexa-blocks/activeTab'
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'reusable' => false
		),
		'editorScript' => 'file:./index.js'
	),
	'tabs' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'codexa-blocks/tabs',
		'version' => '1.0.0',
		'title' => 'Tabs',
		'category' => 'codexa-blocks',
		'description' => 'Content in tabs: visitors click a tab to show its content. Tabs run across the top or down the side; on a narrow screen they wrap onto more lines.',
		'keywords' => array(
			'tabs',
			'tabbed',
			'panels',
			'toggle'
		),
		'textdomain' => 'codexa-blocks',
		'allowedBlocks' => array(
			'codexa-blocks/tab'
		),
		'attributes' => array(
			'anchor' => array(
				'type' => 'string'
			),
			'orientation' => array(
				'type' => 'string',
				'enum' => array(
					'horizontal',
					'vertical'
				),
				'default' => 'horizontal'
			),
			'tabAlign' => array(
				'type' => 'string',
				'enum' => array(
					'start',
					'center',
					'end',
					'stretch'
				),
				'default' => 'start'
			),
			'initialTab' => array(
				'type' => 'integer',
				'default' => 0
			),
			'tabColor' => array(
				'type' => 'string'
			),
			'tabBackground' => array(
				'type' => 'string'
			),
			'tabHoverColor' => array(
				'type' => 'string'
			),
			'tabHoverBackground' => array(
				'type' => 'string'
			),
			'tabActiveColor' => array(
				'type' => 'string'
			),
			'tabActiveBackground' => array(
				'type' => 'string'
			),
			'tabBorderColor' => array(
				'type' => 'string'
			),
			'tabHoverBorderColor' => array(
				'type' => 'string'
			),
			'tabActiveBorderColor' => array(
				'type' => 'string'
			),
			'tabBorderWidth' => array(
				'type' => 'object'
			),
			'tabBorderRadius' => array(
				'type' => 'object'
			),
			'tabGap' => array(
				'type' => 'object'
			),
			'tabPadding' => array(
				'type' => 'object'
			),
			'tabTypography' => array(
				'type' => 'object'
			),
			'contentColor' => array(
				'type' => 'string'
			),
			'contentLinkColor' => array(
				'type' => 'string'
			),
			'contentLinkHoverColor' => array(
				'type' => 'string'
			),
			'contentBackground' => array(
				'type' => 'string'
			),
			'contentBorderColor' => array(
				'type' => 'string'
			),
			'contentBorderWidth' => array(
				'type' => 'object'
			),
			'contentBorderRadius' => array(
				'type' => 'object'
			),
			'contentPadding' => array(
				'type' => 'object'
			),
			'padding' => array(
				'type' => 'object'
			),
			'margin' => array(
				'type' => 'object'
			),
			'borderWidth' => array(
				'type' => 'object'
			),
			'borderStyle' => array(
				'type' => 'string',
				'enum' => array(
					'solid',
					'dashed',
					'dotted',
					'double'
				)
			),
			'borderColor' => array(
				'type' => 'string'
			),
			'borderRadius' => array(
				'type' => 'object'
			),
			'backgroundImage' => array(
				'type' => 'object'
			),
			'backgroundPosition' => array(
				'type' => 'object'
			),
			'backgroundSize' => array(
				'type' => 'string',
				'enum' => array(
					'cover',
					'contain',
					'auto'
				)
			),
			'backgroundRepeat' => array(
				'type' => 'string',
				'enum' => array(
					'no-repeat',
					'repeat'
				)
			),
			'backgroundAttachment' => array(
				'type' => 'string',
				'enum' => array(
					'scroll',
					'fixed'
				)
			),
			'overlayColor' => array(
				'type' => 'object'
			),
			'overlayGradient' => array(
				'type' => 'object'
			),
			'overlayOpacity' => array(
				'type' => 'object'
			),
			'hideOn' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => array(
			'codexa-blocks-common',
			'file:./style-index.css'
		),
		'viewScript' => 'file:./view.js'
	)
);
