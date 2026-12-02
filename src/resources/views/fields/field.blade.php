@php
    $name = $field->getName();
    $id = 'field-' . $name;
    $type = $field->getType();
    // Passwords are never sent back to the browser, not even from old input.
    $current = $type === 'password' ? null : old($name, $value);
    $error = $errors->first($name) ?: (in_array($type, ['tags', 'keyed'], true) ? $errors->first("{$name}.*") : null);
    $help = $locked
        ? __('settings-ui::ui.locked_help')
        : ($field->getHelp() ?? ($type === 'password' ? __('settings-ui::ui.password_help') : null));
    $describedBy = trim(($help ? "{$id}-help " : '') . ($error ? "{$id}-error" : ''));
@endphp

<div class="su-field @if($field->isFullWidth()) su-field--full @endif" @if($error) data-invalid @endif>
    @if($type === 'toggle')
        {{-- Unchecked boxes are not submitted, so the hidden input sends false. --}}
        <input type="hidden" name="{{ $name }}" value="0" @disabled($field->isDisabled())>
        <label class="su-toggle" for="{{ $id }}">
            <input type="checkbox"
                   id="{{ $id }}"
                   name="{{ $name }}"
                   value="1"
                   role="switch"
                   @checked((bool) $current)
                   @disabled($field->isDisabled())
                   @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
            <span class="su-toggle__track" aria-hidden="true"></span>
            <span class="su-label">{{ $field->getLabel() }}</span>
            @if($locked)
                <span class="su-badge">{{ __('settings-ui::ui.locked') }}</span>
            @endif
        </label>
    @else
        <label class="su-label" id="{{ $id }}-label" @unless($type === 'keyed') for="{{ $id }}" @endunless>
            {{ $field->getLabel() }}
            @if($field->isRequired() && $type !== 'password')
                <span class="su-required" aria-hidden="true">*</span>
            @endif
            @if($locked)
                <span class="su-badge">{{ __('settings-ui::ui.locked') }}</span>
            @endif
        </label>

        @if($type === 'select')
            <select id="{{ $id }}"
                    name="{{ $name }}"
                    class="su-select"
                    @required($field->isRequired())
                    @disabled($field->isDisabled())
                    @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
                @unless($field->isRequired() && filled($current))
                    <option value="">{{ $field->getPlaceholder() ?? '—' }}</option>
                @endunless
                @foreach($field->getOptions() as $optionValue => $optionLabel)
                    <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>{{ $optionLabel }}</option>
                @endforeach
            </select>
        @elseif($type === 'tags')
            {{-- Each chip posts a hidden name[] input. The entry input keeps the
                 name too, so without the script it still adds one item per save. --}}
            <div class="su-tags" data-tags>
                @foreach(array_values((array) $current) as $index => $item)
                    @include('settings-ui::fields.tag', [
                        'item' => $item,
                        'invalid' => $errors->has("{$name}.{$index}"),
                        'disabled' => $field->isDisabled(),
                    ])
                @endforeach
                <input type="{{ $field->getInputType() }}"
                       id="{{ $id }}"
                       name="{{ $name }}[]"
                       class="su-tags__input"
                       data-tags-input
                       autocomplete="off"
                       @if($field->getPlaceholder()) placeholder="{{ $field->getPlaceholder() }}" @endif
                       @disabled($field->isDisabled())
                       @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
                <template data-tag-template>
                    @include('settings-ui::fields.tag', ['item' => null, 'disabled' => false])
                </template>
            </div>
        @elseif($type === 'keyed')
            <div class="su-keyed" role="group" aria-labelledby="{{ $id }}-label">
                @foreach($field->getOptions() as $key => $keyLabel)
                    <label class="su-keyed__label" for="{{ $id }}-{{ $key }}">{{ $keyLabel }}</label>
                    <input type="{{ $field->getInputType() }}"
                           id="{{ $id }}-{{ $key }}"
                           name="{{ $name }}[{{ $key }}]"
                           class="su-input"
                           value="{{ ((array) $current)[$key] ?? '' }}"
                           @if($field->getPlaceholder()) placeholder="{{ $field->getPlaceholder() }}" @endif
                           @if($errors->has("{$name}.{$key}")) aria-invalid="true" @endif
                           @disabled($field->isDisabled())
                           @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
                @endforeach
            </div>
        @elseif($type === 'textarea' || $type === 'json')
            <textarea id="{{ $id }}"
                      name="{{ $name }}"
                      class="su-input @if($type === 'json') su-mono @endif"
                      rows="{{ $type === 'json' ? 8 : 4 }}"
                      spellcheck="{{ $type === 'json' ? 'false' : 'true' }}"
                      @if($field->getPlaceholder()) placeholder="{{ $field->getPlaceholder() }}" @endif
                      @required($field->isRequired())
                      @disabled($field->isDisabled())
                      @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>{{ $current }}</textarea>
        @elseif($type === 'secret-json')
            @php
                // Compact for the one-line masked input, indented for the revealed box.
                $decoded = is_string($current) ? json_decode($current, true) : null;
                $flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE;
                $oneLine = is_array($decoded) ? json_encode($decoded, $flags) : $current;
                $formatted = is_array($decoded) ? json_encode($decoded, $flags | JSON_PRETTY_PRINT) : $current;
            @endphp
            {{-- Only the visible control is enabled, so only it is submitted. Without the
                 script the masked input works alone, as a secret field does. --}}
            <div class="su-password su-secret-json" data-secret-json>
                <input type="password"
                       id="{{ $id }}"
                       name="{{ $name }}"
                       class="su-input"
                       autocomplete="new-password"
                       value="{{ $oneLine }}"
                       @if($field->getPlaceholder()) placeholder="{{ $field->getPlaceholder() }}" @endif
                       @required($field->isRequired())
                       @disabled($field->isDisabled())
                       @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
                <textarea id="{{ $id }}-text"
                          name="{{ $name }}"
                          class="su-input su-mono"
                          rows="10"
                          spellcheck="false"
                          autocomplete="off"
                          hidden
                          disabled
                          @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>{{ $formatted }}</textarea>
                <button type="button"
                        class="su-password__toggle"
                        data-password-toggle
                        aria-controls="{{ $id }} {{ $id }}-text"
                        aria-pressed="false"
                        aria-label="{{ __('settings-ui::ui.show_password') }}"
                        title="{{ __('settings-ui::ui.show_password') }}"
                        hidden
                        @disabled($field->isDisabled())>
                    <svg class="su-icon-eye" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg class="su-icon-eye-off" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.6 5.1A10.4 10.4 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-2.2 3.2M6.6 6.6C3.7 8.4 2 12 2 12s3.5 7 10 7c1.9 0 3.6-.6 5-1.5M9.9 9.9a3 3 0 0 0 4.2 4.2M2 2l20 20"/>
                    </svg>
                </button>
            </div>
        @elseif($type === 'password' || $type === 'secret')
            {{-- The reveal button only shows once the script can make it work. A secret
                 field carries its stored value; a password field never does. --}}
            <div class="su-password" data-password>
                <input type="password"
                       id="{{ $id }}"
                       name="{{ $name }}"
                       class="su-input"
                       autocomplete="new-password"
                       @if($type === 'secret') value="{{ $current }}" @endif
                       @if($field->getPlaceholder()) placeholder="{{ $field->getPlaceholder() }}" @endif
                       @foreach($field->getAttributes() as $attribute => $attributeValue) {{ $attribute }}="{{ $attributeValue }}" @endforeach
                       @required($type === 'secret' && $field->isRequired())
                       @disabled($field->isDisabled())
                       @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
                <button type="button"
                        class="su-password__toggle"
                        data-password-toggle
                        aria-controls="{{ $id }}"
                        aria-pressed="false"
                        aria-label="{{ __('settings-ui::ui.show_password') }}"
                        title="{{ __('settings-ui::ui.show_password') }}"
                        hidden
                        @disabled($field->isDisabled())>
                    <svg class="su-icon-eye" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg class="su-icon-eye-off" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.6 5.1A10.4 10.4 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-2.2 3.2M6.6 6.6C3.7 8.4 2 12 2 12s3.5 7 10 7c1.9 0 3.6-.6 5-1.5M9.9 9.9a3 3 0 0 0 4.2 4.2M2 2l20 20"/>
                    </svg>
                </button>
            </div>
        @else
            <input type="{{ $field->getInputType() }}"
                   id="{{ $id }}"
                   name="{{ $name }}"
                   class="su-input @if($type === 'color') su-input--color @endif"
                   value="{{ $current }}"
                   @if($field->getPlaceholder()) placeholder="{{ $field->getPlaceholder() }}" @endif
                   @foreach($field->getAttributes() as $attribute => $attributeValue) {{ $attribute }}="{{ $attributeValue }}" @endforeach
                   @required($field->isRequired())
                   @disabled($field->isDisabled())
                   @if($describedBy) aria-describedby="{{ $describedBy }}" @endif>
        @endif
    @endif

    @if($help)
        <p class="su-help" id="{{ $id }}-help">{{ $help }}</p>
    @endif

    @if($error)
        <p class="su-error" id="{{ $id }}-error">{{ $error }}</p>
    @endif
</div>
