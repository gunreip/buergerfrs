{{-- resources/views/components/management/people/create-person/sections/⚡emergency-contact.blade.php --}}

<flux:card>
    <div class="space-y-6">

        <div class="grid gap-4 md:grid-cols-2">

            <flux:field class="col-span-2 mb-3">
                <div class="flex items-start justify-between gap-4">
                    <flux:heading size="lg">
                        <span class="border-b-1 border-zinc-800/10 pb-2 pr-4 dark:border-white/20">
                            <flux:icon.siren class="mr-2 inline-block" />
                            {{ __('Person Emergency Contact Information') }}
                        </span>
                    </flux:heading>

                    <div class="flex flex-wrap items-center justify-end gap-2">
                        <x-ui.badge.created-password :password="$generatedPassword" />

                        <x-ui.badge.test-data :show="$isTestData" />
                    </div>
                </div>
            </flux:field>

            {{-- Emergency contact name --}}
            <flux:field>
                <x-ui.tooltip.trigger
                    title="{{ __('translation-workbench.name.name') }}"
                    field="emergencyContactName"
                    text="{{ __('Please enter the name of the emergency contact. This is important for correctly identifying the person\'s emergency contact and for any name-specific validations.') }}"
                    :required="$this->isRequiredField('emergencyContactName')"
                >
                    <flux:label for="create-person-emergency-contact-name">
                        {{ __('translation-workbench.name.name') }}
                        <x-ui.tooltip.badge-required :required="$this->isRequiredField('emergencyContactName')" />
                    </flux:label>
                </x-ui.tooltip.trigger>

                <flux:input.group>
                    <flux:input.group.prefix>
                        <flux:icon.user />
                    </flux:input.group.prefix>

                    <flux:input
                        id="create-person-emergency-contact-name"
                        name="emergencyContactName"
                        type="text"
                        wire:model.live.debounce.500ms="emergencyContactName"
                        autocomplete="new-password"
                        copyable
                        clearable
                    />
                </flux:input.group>

                <flux:error name="emergencyContactName" />
            </flux:field>

            {{-- Emergency contact relationship --}}
            <flux:field>
                <x-ui.tooltip.trigger
                    title="{{ __('Relationship') }}"
                    field="emergencyContactRelationship"
                    text="{{ __('Please select the relationship of the emergency contact to the person. This is important for correctly identifying the person\'s emergency contact and for any relationship-specific validations.') }}"
                    :required="$this->isRequiredField('emergencyContactRelationship')"
                >
                    <flux:label for="create-person-emergency-contact-relationship">
                        {{ __('Relationship') }}
                        <x-ui.tooltip.badge-required :required="$this->isRequiredField('emergencyContactRelationship')" />
                    </flux:label>
                </x-ui.tooltip.trigger>

                <flux:input.group>
                    <flux:input.group.prefix>
                        <flux:icon.user-group />
                    </flux:input.group.prefix>

                    <flux:select
                        id="create-person-emergency-contact-relationship"
                        name="emergencyContactRelationship"
                        placeholder="{{ __('Please select') }}"
                        variant="listbox"
                        searchable
                        copyable
                        clearable
                        wire:model.live="emergencyContactRelationship"
                    >
                        @foreach ($emergencyContactRelationshipOptions as $value => $label)
                            <flux:select.option :value="$value">
                                {{ \Gunreip\TranslationWorkbench\Foundation\TranslationWorkbenchOption::label('management.people.create_person.sections.emergency_contact.emergency_contact_relationship_options', (string) $value, $label) }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>
                </flux:input.group>

                <flux:error name="emergencyContactRelationship" />
            </flux:field>
        </div>

        <div class="grid gap-4 md:grid-cols-2">

            {{-- Emergency contact phone --}}
            <flux:field>
                <x-ui.tooltip.trigger
                    title="{{ __('buergerfrs.phone.phone') }}"
                    field="emergencyContactPhone"
                    text="{{ __('Please enter the phone number of the emergency contact. This is important for correctly identifying the person\'s emergency contact and for any phone-specific validations.') }}"
                    :required="$this->isRequiredField('emergencyContactPhone')"
                >
                    <flux:label for="create-person-emergency-contact-phone">
                        {{ __('buergerfrs.phone.phone') }}
                        <x-ui.tooltip.badge-required :required="$this->isRequiredField('emergencyContactPhone')" />
                    </flux:label>
                </x-ui.tooltip.trigger>

                <flux:input.group>
                    <flux:input.group.prefix>
                        <flux:icon.phone />
                    </flux:input.group.prefix>

                    <flux:input
                        id="create-person-emergency-contact-phone"
                        name="emergencyContactPhone"
                        type="tel"
                        wire:model.live.debounce.500ms="emergencyContactPhone"
                        autocomplete="new-password"
                        copyable
                        clearable
                    />
                </flux:input.group>

                <flux:error name="emergencyContactPhone" />
            </flux:field>

            {{-- Emergency contact email --}}
            <flux:field>
                <x-ui.tooltip.trigger
                    title="{{ __('Email') }}"
                    field="emergencyContactEmail"
                    text="{{ __('Please enter the email address of the emergency contact. This is important for correctly identifying the person\'s emergency contact and for any email-specific validations.') }}"
                    :required="$this->isRequiredField('emergencyContactEmail')"
                >
                    <flux:label for="create-person-emergency-contact-email">
                        {{ __('Email') }}
                        <x-ui.tooltip.badge-required :required="$this->isRequiredField('emergencyContactEmail')" />
                    </flux:label>
                </x-ui.tooltip.trigger>

                <flux:input.group>
                    <flux:input.group.prefix>
                        <flux:icon.envelope />
                    </flux:input.group.prefix>

                    <flux:input
                        id="create-person-emergency-contact-email"
                        name="emergencyContactEmail"
                        type="email"
                        wire:model.live.debounce.500ms="emergencyContactEmail"
                        autocomplete="new-password"
                        copyable
                        clearable
                    />
                </flux:input.group>

                <flux:error name="emergencyContactEmail" />
            </flux:field>
        </div>
    </div>
</flux:card>
