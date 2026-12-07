<flux:callout color="green" icon="check-check" :heading="__('translation-workbench.tabs.completed')">
    @include('translation-workbench::livewire.translation-workbench.tabs.source-replacement.filters', ['showCompletedTranslationSearch' => true])

    <livewire:translation-workbench.source-replacement-table
        :search="$sourceReplacementSearch"
        :finding-id="$sourceReplacementFindingId"
        :key-id="$sourceReplacementKeyId"
        :translation-search="$completedTranslationSearch"
        :translation-case-sensitive="$textSearchOptions['completedTranslationSearch']['case'] ?? false"
        :translation-whole-word="$textSearchOptions['completedTranslationSearch']['word'] ?? false"
        :case-sensitive="$textSearchOptions['sourceReplacementSearch']['case'] ?? false"
        :whole-word="$textSearchOptions['sourceReplacementSearch']['word'] ?? false"
        :per-page="$sourceReplacementPerPage"
        :completed="true"
        :last-event="$sourceReplacementLastEvent"
        :check-version="$sourceReplacementCheckVersion"
        :test-token="$testToken"
        :key="'completed-table-' . $testToken"
    />

</flux:callout>
