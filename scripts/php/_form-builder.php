<?php
/**
 * Helpers for building Fluent Forms forms in code.
 *
 * Forms live here, in Git, rather than being clicked together in the admin.
 * That way a form can be reviewed in a diff, rebuilt from nothing, and
 * restored after somebody deletes one — none of which is true of a form that
 * only exists in a database table.
 *
 * The shapes below follow Fluent Forms' own predefined templates. They are
 * verbose because the plugin's editor is verbose; the helpers exist so the
 * form definitions themselves stay readable.
 *
 * @package Brightwell
 */

defined( 'ABSPATH' ) || exit;

/** Fluent Forms keys every element by a unique string. */
function bw_key() {
	static $n = 0;
	++$n;
	return 'el_bw_' . $n . '_' . substr( md5( (string) $n ), 0, 8 );
}

/** No conditional logic. */
function bw_no_logic() {
	return array(
		'type'       => 'any',
		'status'     => false,
		'conditions' => array( array( 'field' => '', 'value' => '', 'operator' => '' ) ),
	);
}

/**
 * Show this field only when another field has one of the given values.
 *
 * @param string $field    The name attribute of the field being tested.
 * @param array  $values   Any one of these shows the field.
 * @param string $operator Comparison, '=' unless stated.
 */
function bw_show_when( $field, array $values, $operator = '=' ) {
	$conditions = array();
	foreach ( $values as $value ) {
		$conditions[] = array( 'field' => $field, 'value' => $value, 'operator' => $operator );
	}

	return array(
		'type'       => 'any',
		'status'     => true,
		'conditions' => $conditions,
	);
}

function bw_required( $message ) {
	return array( 'required' => array( 'value' => true, 'message' => $message ) );
}

function bw_optional() {
	return array( 'required' => array( 'value' => false, 'message' => '', 'global' => true ) );
}

/** A single-line text field. */
function bw_text( $name, $label, $args = array() ) {
	return array(
		'index'      => 0,
		'element'    => 'input_text',
		'attributes' => array(
			'type'        => $args['type'] ?? 'text',
			'name'        => $name,
			'value'       => '',
			'id'          => '',
			'class'       => '',
			'placeholder' => $args['placeholder'] ?? '',
			'maxlength'   => '',
		),
		'settings'   => array(
			'container_class'           => $args['class'] ?? '',
			'label'                     => $label,
			'label_placement'           => '',
			'admin_field_label'         => $args['admin_label'] ?? $label,
			'help_message'              => $args['help'] ?? '',
			'prefix_label'              => '',
			'suffix_label'              => '',
			'validation_rules'          => $args['rules'] ?? bw_optional(),
			'conditional_logics'        => $args['logic'] ?? bw_no_logic(),
			'is_unique'                 => 'no',
			'unique_validation_message' => '',
		),
		'editor_options' => array(
			'title'      => 'Simple Text',
			'icon_class' => 'ff-edit-text',
			'template'   => 'inputText',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** An email field. Fluent Forms validates the format itself. */
function bw_email( $name, $label, $args = array() ) {
	return array(
		'index'      => 0,
		'element'    => 'input_email',
		'attributes' => array(
			'type'        => 'email',
			'name'        => $name,
			'value'       => '',
			'id'          => '',
			'class'       => '',
			'placeholder' => $args['placeholder'] ?? '',
		),
		'settings'   => array(
			'container_class'    => $args['class'] ?? '',
			'label'              => $label,
			'label_placement'    => '',
			'admin_field_label'  => $args['admin_label'] ?? $label,
			'help_message'       => $args['help'] ?? '',
			'prefix_label'       => '',
			'suffix_label'       => '',
			'validation_rules'   => $args['rules'] ?? bw_optional(),
			'conditional_logics' => $args['logic'] ?? bw_no_logic(),
			'is_unique'          => 'no',
		),
		'editor_options' => array(
			'title'      => 'Email Address',
			'icon_class' => 'ff-edit-email',
			'template'   => 'inputText',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** A dropdown. $options is value => label. */
function bw_select( $name, $label, array $options, $args = array() ) {
	return array(
		'index'      => 0,
		'element'    => 'select',
		'attributes' => array(
			'name'  => $name,
			'value' => $args['default'] ?? '',
			'id'    => '',
			'class' => '',
		),
		'settings'   => array(
			'container_class'    => $args['class'] ?? '',
			'label'              => $label,
			'label_placement'    => '',
			'admin_field_label'  => $args['admin_label'] ?? $label,
			'help_message'       => $args['help'] ?? '',
			'placeholder'        => $args['placeholder'] ?? '',
			/*
			 * Fluent Forms resolves two smartcodes here: {get.name} reads a
			 * query parameter, and {embed_post.post_title} is the title of the
			 * page the form sits in. A value that matches no option simply
			 * leaves the placeholder showing, so neither can misfire.
			 */
			'dynamic_default_value' => $args['dynamic_default'] ?? '',
			'validation_rules'   => $args['rules'] ?? bw_optional(),
			'conditional_logics' => $args['logic'] ?? bw_no_logic(),
		),
		'options'    => $options,
		'editor_options' => array(
			'title'      => 'Dropdown',
			'icon_class' => 'icon-caret-square-o-down',
			'element'    => 'select',
			'template'   => 'select',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** Radio buttons. */
function bw_radio( $name, $label, array $options, $args = array() ) {
	return array(
		'index'      => 0,
		'element'    => 'input_radio',
		'attributes' => array(
			'type'  => 'radio',
			'name'  => $name,
			'value' => $args['default'] ?? '',
		),
		'settings'   => array(
			'container_class'    => $args['class'] ?? '',
			'label'              => $label,
			'admin_field_label'  => $args['admin_label'] ?? $label,
			'label_placement'    => '',
			'display_type'       => $args['display'] ?? '',
			'help_message'       => $args['help'] ?? '',
			'validation_rules'   => $args['rules'] ?? bw_optional(),
			'conditional_logics' => $args['logic'] ?? bw_no_logic(),
		),
		'options'    => $options,
		'editor_options' => array(
			'title'      => 'Radio Button',
			'icon_class' => 'icon-dot-circle-o',
			'element'    => 'input-radio',
			'template'   => 'inputRadio',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** Checkboxes. */
function bw_checkbox( $name, $label, array $options, $args = array() ) {
	return array(
		'index'      => 0,
		'element'    => 'input_checkbox',
		'attributes' => array(
			'type'  => 'checkbox',
			'name'  => $name,
			'value' => array(),
		),
		'settings'   => array(
			'container_class'    => $args['class'] ?? '',
			'label'              => $label,
			'admin_field_label'  => $args['admin_label'] ?? $label,
			'label_placement'    => '',
			'display_type'       => $args['display'] ?? '',
			'help_message'       => $args['help'] ?? '',
			'validation_rules'   => $args['rules'] ?? bw_optional(),
			'conditional_logics' => $args['logic'] ?? bw_no_logic(),
		),
		'options'    => $options,
		'editor_options' => array(
			'title'      => 'Check Box',
			'icon_class' => 'icon-check-square-o',
			'template'   => 'inputCheckbox',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** A multi-line text field. */
function bw_textarea( $name, $label, $args = array() ) {
	return array(
		'index'      => 0,
		'element'    => 'textarea',
		'attributes' => array(
			'name'        => $name,
			'value'       => '',
			'id'          => '',
			'class'       => '',
			'placeholder' => $args['placeholder'] ?? '',
			'rows'        => $args['rows'] ?? 4,
			'cols'        => 2,
		),
		'settings'   => array(
			'container_class'    => $args['class'] ?? '',
			'label'              => $label,
			'admin_field_label'  => $args['admin_label'] ?? $label,
			'label_placement'    => '',
			'help_message'       => $args['help'] ?? '',
			'validation_rules'   => $args['rules'] ?? bw_optional(),
			'conditional_logics' => $args['logic'] ?? bw_no_logic(),
		),
		'editor_options' => array(
			'title'      => 'Text Area',
			'icon_class' => 'ff-edit-textarea',
			'template'   => 'inputTextarea',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** A date picker. */
function bw_date( $name, $label, $args = array() ) {
	return array(
		'index'      => 0,
		'element'    => 'input_date',
		'attributes' => array(
			'type'        => 'text',
			'name'        => $name,
			'value'       => '',
			'id'          => '',
			'class'       => '',
			'placeholder' => $args['placeholder'] ?? '',
		),
		'settings'   => array(
			'container_class'    => $args['class'] ?? '',
			'label'              => $label,
			'admin_field_label'  => $args['admin_label'] ?? $label,
			'label_placement'    => '',
			'help_message'       => $args['help'] ?? '',
			'date_format'        => 'd/m/Y',
			'validation_rules'   => $args['rules'] ?? bw_optional(),
			'conditional_logics' => $args['logic'] ?? bw_no_logic(),
		),
		'editor_options' => array(
			'title'      => 'Date / Time',
			'icon_class' => 'ff-edit-date',
			'template'   => 'inputText',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** A block of explanatory copy inside the form. */
function bw_html( $html, $logic = null ) {
	return array(
		'index'      => 0,
		'element'    => 'custom_html',
		'attributes' => array(),
		'settings'   => array(
			'html_codes'         => $html,
			'conditional_logics' => $logic ?? bw_no_logic(),
		),
		'editor_options' => array(
			'title'      => 'Custom HTML',
			'icon_class' => 'icon-code',
			'template'   => 'customHTML',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** A heading that divides a long form into parts. */
function bw_section( $title, $description = '' ) {
	return array(
		'index'      => 0,
		'element'    => 'section_break',
		'attributes' => array( 'id' => '', 'class' => '' ),
		'settings'   => array(
			'label'              => $title,
			'description'        => $description,
			'align'              => 'left',
			'container_class'    => '',
			'conditional_logics' => bw_no_logic(),
		),
		'editor_options' => array(
			'title'      => 'Section Break',
			'icon_class' => 'ff-edit-section-break',
			'template'   => 'sectionBreak',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** A hidden field, for recording where an enquiry came from. */
function bw_hidden( $name, $value ) {
	return array(
		'index'      => 0,
		'element'    => 'input_hidden',
		'attributes' => array( 'name' => $name, 'value' => $value, 'type' => 'hidden' ),
		'settings'   => array(
			'container_class'    => '',
			'admin_field_label'  => ucfirst( str_replace( '_', ' ', $name ) ),
			'label'              => '',
			'validation_rules'   => array(),
			'conditional_logics' => bw_no_logic(),
		),
		'editor_options' => array(
			'title'      => 'Hidden Field',
			'icon_class' => 'ff-edit-hidden',
			'template'   => 'inputHidden',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** The consent tick. Required, and never pre-ticked: UK GDPR asks for both. */
function bw_consent( $name, $label, $checkbox_text ) {
	return array(
		'index'      => 0,
		'element'    => 'input_checkbox',
		'attributes' => array( 'type' => 'checkbox', 'name' => $name, 'value' => array() ),
		'settings'   => array(
			'container_class'    => 'bw-ff-consent',
			'label'              => $label,
			'admin_field_label'  => $label,
			'label_placement'    => '',
			'display_type'       => '',
			'help_message'       => '',
			'validation_rules'   => bw_required( 'Please tick the box so we know we may reply to you.' ),
			'conditional_logics' => bw_no_logic(),
		),
		'options'    => array( 'yes' => $checkbox_text ),
		'editor_options' => array(
			'title'      => 'Check Box',
			'icon_class' => 'icon-check-square-o',
			'template'   => 'inputCheckbox',
		),
		'uniqElKey'  => bw_key(),
	);
}

/**
 * Cloudflare Turnstile.
 *
 * It sets no cookie and does not profile the visitor, so it keeps the cookie
 * banner honest in a way reCAPTCHA would not. Without keys it renders nothing
 * and the honeypot does the work, which is why it is safe to add now.
 */
function bw_turnstile() {
	return array(
		'index'      => 0,
		'element'    => 'turnstile',
		'attributes' => array( 'name' => 'turnstile' ),
		'settings'   => array(
			'container_class'    => '',
			'label'              => '',
			'validation_rules'   => array(
				'required' => array( 'value' => true, 'message' => 'Please complete the spam check.' ),
			),
			'conditional_logics' => bw_no_logic(),
		),
		'editor_options' => array(
			'title'      => 'Turnstile',
			'icon_class' => 'ff-edit-captcha',
			'template'   => 'turnstile',
		),
		'uniqElKey'  => bw_key(),
	);
}

/** The submit button, in the brand's colours. */
function bw_submit( $text ) {
	return array(
		'uniqElKey'  => bw_key(),
		'element'    => 'button',
		'attributes' => array( 'type' => 'submit', 'class' => '' ),
		'settings'   => array(
			'align'            => 'left',
			'button_style'     => 'default',
			'container_class'  => '',
			'help_message'     => '',
			'background_color' => '#0B6B5A',
			'button_size'      => 'md',
			'color'            => '#ffffff',
			'button_ui'        => array( 'type' => 'default', 'text' => $text, 'img_url' => '' ),
			'normal_styles'    => array(
				'backgroundColor' => '#0B6B5A',
				'borderColor'     => '#0B6B5A',
				'color'           => '#ffffff',
				'borderRadius'    => '999px',
				'minWidth'        => '',
			),
			'hover_styles'     => array(
				'backgroundColor' => '#084D41',
				'borderColor'     => '#084D41',
				'color'           => '#ffffff',
				'borderRadius'    => '999px',
				'minWidth'        => '',
			),
			'current_state'    => 'normal_styles',
		),
		'editor_options' => array( 'title' => 'Submit Button' ),
	);
}

/** Give every field its running order, which Fluent Forms expects. */
function bw_index_fields( array $fields ) {
	foreach ( $fields as $i => $field ) {
		$fields[ $i ]['index'] = $i;
	}
	return $fields;
}
