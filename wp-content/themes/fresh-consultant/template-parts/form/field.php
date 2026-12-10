<?php
/**
 * Reusable form field.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_field = wp_parse_args(
	$args,
	array(
		'name'         => '',
		'label'        => '',
		'type'         => 'text',
		'value'        => '',
		'required'     => false,
		'error'        => '',
		'options'      => array(),
		'rows'         => 4,
		'id'           => '',
		'placeholder'  => '',
		'autocomplete' => '',
		'min'          => '',
	)
);

if ( '' === $fc_field['name'] ) {
	return;
}

$fc_id       = '' !== $fc_field['id'] ? $fc_field['id'] : 'fc-form-' . $fc_field['name'];
$fc_error    = (string) $fc_field['error'];
$fc_error_id = $fc_id . '-error';
$fc_invalid  = '' !== $fc_error ? ' aria-invalid="true" aria-describedby="' . esc_attr( $fc_error_id ) . '"' : '';
?>
<div class="fc-field<?php echo '' !== $fc_error ? ' has-error' : ''; ?>">
	<label class="fc-field__label" for="<?php echo esc_attr( $fc_id ); ?>">
		<?php echo esc_html( $fc_field['label'] ); ?>
		<?php if ( $fc_field['required'] ) : ?>
			<span class="fc-field__required" aria-hidden="true">*</span>
		<?php endif; ?>
	</label>

	<?php if ( 'textarea' === $fc_field['type'] ) : ?>
		<textarea
			class="fc-field__input"
			id="<?php echo esc_attr( $fc_id ); ?>"
			name="<?php echo esc_attr( $fc_field['name'] ); ?>"
			rows="<?php echo (int) $fc_field['rows']; ?>"
			<?php echo $fc_field['required'] ? ' required' : ''; ?>
			<?php echo $fc_invalid; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped attribute string. ?>
		><?php echo esc_textarea( (string) $fc_field['value'] ); ?></textarea>
	<?php elseif ( 'select' === $fc_field['type'] ) : ?>
		<select
			class="fc-field__input"
			id="<?php echo esc_attr( $fc_id ); ?>"
			name="<?php echo esc_attr( $fc_field['name'] ); ?>"
			<?php echo $fc_field['required'] ? ' required' : ''; ?>
			<?php echo $fc_invalid; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped attribute string. ?>
		>
			<?php foreach ( (array) $fc_field['options'] as $fc_value => $fc_text ) : ?>
				<option value="<?php echo esc_attr( (string) $fc_value ); ?>"<?php selected( (string) $fc_field['value'], (string) $fc_value ); ?>><?php echo esc_html( $fc_text ); ?></option>
			<?php endforeach; ?>
		</select>
	<?php else : ?>
		<input
			class="fc-field__input"
			type="<?php echo esc_attr( $fc_field['type'] ); ?>"
			id="<?php echo esc_attr( $fc_id ); ?>"
			name="<?php echo esc_attr( $fc_field['name'] ); ?>"
			value="<?php echo esc_attr( (string) $fc_field['value'] ); ?>"
			<?php echo '' !== $fc_field['placeholder'] ? ' placeholder="' . esc_attr( $fc_field['placeholder'] ) . '"' : ''; ?>
			<?php echo '' !== $fc_field['autocomplete'] ? ' autocomplete="' . esc_attr( $fc_field['autocomplete'] ) . '"' : ''; ?>
			<?php echo '' !== $fc_field['min'] ? ' min="' . esc_attr( (string) $fc_field['min'] ) . '"' : ''; ?>
			<?php echo $fc_field['required'] ? ' required' : ''; ?>
			<?php echo $fc_invalid; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped attribute string. ?>
		>
	<?php endif; ?>

	<?php if ( '' !== $fc_error ) : ?>
		<p class="fc-form-error" id="<?php echo esc_attr( $fc_error_id ); ?>"><?php echo esc_html( $fc_error ); ?></p>
	<?php endif; ?>
</div>
