@props(['id' => 'password-rules'])

<ul id="{{ $id }}" class="password-rules" aria-live="polite">
    <li data-rule="length">At least 8 characters</li>
    <li data-rule="uppercase">At least one uppercase letter</li>
    <li data-rule="lowercase">At least one lowercase letter</li>
    <li data-rule="number">At least one number</li>
    <li data-rule="special">At least one special character</li>
</ul>
