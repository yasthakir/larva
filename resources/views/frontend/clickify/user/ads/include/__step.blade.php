<div class="ads-step">
    <div class="ads-step-inner">

        {{-- All Ads --}}
        <a @class([
            'step-btn',
            'is-active' => Route::is('user.ads.index') && !request()->has('for')
        ]) href="{{ route('user.ads.index') }}">
            {{ __('All Ads') }}
        </a>

        {{-- Free User --}}
        <a @class([
            'step-btn',
            'is-active' => request('for') === 'free_users'
        ]) href="{{ route('user.ads.index', ['for' => 'free_users']) }}">
            {{ __('Free User') }}
        </a>

        {{-- Subscribed Users --}}
        <a @class([
            'step-btn',
            'is-active' => request('for') === 'subscribed_users'
        ]) href="{{ route('user.ads.index', ['for' => 'subscribed_users']) }}">
            {{ __('Subscribed Users') }}
        </a>

        {{-- Both Users --}}
        <a @class([
            'step-btn',
            'is-active' => request('for') === 'both_users'
        ]) href="{{ route('user.ads.index', ['for' => 'both_users']) }}">
            {{ __('Both Users') }}
        </a>

        {{-- My Earnings --}}
        <a @class([
            'step-btn',
            'is-active' => Route::is('user.my.earnings')
        ]) href="{{ route('user.my.earnings') }}">
            {{ __('My Earnings') }}
        </a>

    </div>
</div>
