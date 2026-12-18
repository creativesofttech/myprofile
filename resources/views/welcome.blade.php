<x-layouts.app :title="$pageTitle ?? 'Rukhumuddin Profile'" :seo="$seo ?? []">
    <div id="app" data-portfolio="{{ json_encode($portfolioPayload ?? []) }}"></div>
</x-layouts.app>
