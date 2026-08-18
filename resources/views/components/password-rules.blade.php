@props(['id' => 'password-rules'])

<ul id="{{ $id }}" class="password-rules" aria-live="polite">
    <li data-rule="length" aria-label="Not met: at least 8 characters">At least 8 characters</li>
    <li data-rule="uppercase" aria-label="Not met: at least one uppercase letter">At least one uppercase letter</li>
    <li data-rule="lowercase" aria-label="Not met: at least one lowercase letter">At least one lowercase letter</li>
    <li data-rule="number" aria-label="Not met: at least one number">At least one number</li>
    <li data-rule="special" aria-label="Not met: at least one special character">At least one special character</li>
</ul>
