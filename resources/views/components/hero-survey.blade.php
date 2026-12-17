{{-- Hero survey, styled like escapesportugal.com: white card, serif question, square tiles with thin line icons.
     variant="home": rounded card with "★ Excellent 182+ verified reviews" above and Fully Protected / Trusted / Real Support
     below (as on the source home page); "inner": plain white box (tour type, package and inner pages).
     Alpine logic heroQuiz and the same <x-enquiry-form>, so every answer still posts to POST /enquiry. --}}
@props(['variant' => 'inner'])
@php $steps = \App\Models\QuizStep::forQuiz(); $first = $steps[0] ?? null; $home = $variant === 'home'; @endphp
<section id="quote" aria-labelledby="quiz-title" class="scroll-mt-28 bg-white text-ink {{ $home ? 'rounded-2xl shadow-2xl' : 'shadow-xl' }}"
         x-data="heroQuiz(@js($steps))" x-ref="card">
    <h2 id="quiz-title" class="sr-only">Find your Portugal tour: quick survey</h2>
    <div class="{{ $home ? 'px-5 py-6 sm:px-11 sm:py-8' : 'px-4 py-4 sm:px-12 sm:py-5' }}">
        @if($home)
            <p class="mb-2 text-center font-ui text-sm text-[#444]">&#9733; Excellent 182+ verified reviews</p>
        @endif
        <noscript>
            <p class="text-center text-sm font-bold">Tell us about your trip and we will send a quote.</p>
            <div class="mt-3"><x-enquiry-form form-id="hero-plain" form-name="hero_quiz" :extras="true" :in-noscript="true"/></div>
        </noscript>

        {{-- First question rendered on the server (fast first paint); Alpine swaps in the live version, which looks the same --}}
        @if($first)
            {{-- flow-root, text-wrap and the empty mt-3 line below copy the live <fieldset>, <legend> and Back line, so nothing moves when it swaps --}}
            <div x-show="!ready" x-ref="ssr" inert aria-hidden="true" class="flow-root">
                <p class="text-center font-display text-lg font-semibold text-wrap text-[#111] sm:text-xl">{{ $first['question'] }}</p>
                @if($first['type'] === 'tiles')
                    <div class="mx-auto mt-4 grid max-w-xl grid-cols-[repeat(var(--cols),minmax(0,1fr))] gap-2.5 {{ count($first['options']) === 4 ? 'max-sm:!grid-cols-2' : '' }}" style="--cols: {{ min(4, count($first['options'])) }}">
                        @foreach($first['options'] as $o)
                            <span class="flex min-h-24 flex-col items-center justify-center gap-1.5 border border-[#c8c8c8] bg-white p-2 text-center font-alt text-[0.95rem] text-[#333] sm:min-h-[7.5rem]">
                                @if($o['img'])<img src="{{ $o['img'] }}" alt="" width="44" height="44" class="size-11">@elseif($o['svg'])<span class="text-[#222] [&>svg]:size-11">{!! $o['svg'] !!}</span>@else<span class="text-3xl">{{ $o['icon'] }}</span>@endif
                                {{ $o['label'] }}
                            </span>
                        @endforeach
                    </div>
                @endif
                <p class="mt-3 text-center"></p>
            </div>
        @endif

        <div x-cloak :style="!touched && holdH ? 'min-height:' + holdH + 'px' : ''">
            <template x-if="!onForm && step">
                <fieldset :class="touched && 'animate-fade-up'" :key="i">
                    <legend class="w-full text-center font-display text-lg font-semibold text-[#111] sm:text-xl" x-text="step.question"></legend>
                    <p class="mt-0.5 text-center font-ui text-[0.65rem] font-semibold uppercase tracking-[0.16em] text-ink-soft" x-show="i > 0" x-text="'Question ' + (i + 1) + ' of ' + total"></p>
                    <div x-show="step.type === 'tiles'" class="mx-auto mt-4 grid max-w-xl grid-cols-[repeat(var(--cols),minmax(0,1fr))] gap-2.5" :class="step.options.length === 4 && 'max-sm:!grid-cols-2'" :style="{ '--cols': Math.min(4, step.options.length) }">
                        <template x-for="(o, idx) in step.options" :key="o.label">
                            <button type="button" @click="pick(o.label)" :data-autofocus="idx === 0 ? '' : null"
                                    class="flex min-h-24 flex-col items-center justify-center gap-1.5 border bg-white p-2 text-center font-alt text-[0.95rem] text-[#333] transition hover:border-brand-orange hover:shadow-md sm:min-h-[7.5rem]"
                                    :class="answers[step.key] === o.label ? 'border-brand-orange ring-2 ring-brand-orange/30' : 'border-[#c8c8c8]'" :aria-pressed="answers[step.key] === o.label">
                                <img x-show="o.img" :src="o.img" alt="" width="44" height="44" class="size-11">
                                <span x-show="!o.img && o.svg" class="text-[#222] [&>svg]:size-11" x-html="o.svg" aria-hidden="true"></span>
                                <span x-show="!o.img && !o.svg" class="text-3xl" x-text="o.icon" aria-hidden="true"></span>
                                <span x-text="o.label"></span>
                            </button>
                        </template>
                    </div>
                    <div x-show="step.type === 'dropdown'" class="mx-auto mt-4 max-w-md">
                        <label class="sr-only" :for="'q-' + step.key" x-text="step.question"></label>
                        <select :id="'q-' + step.key" class="field-input" x-model="answers[step.key]" @change="$nextTick(() => next())" data-autofocus>
                            <option value="">Please select...</option>
                            <template x-for="o in step.options" :key="o.label"><option :value="o.label" x-text="o.label"></option></template>
                        </select>
                        <button type="button" x-show="answers[step.key]" class="btn btn-primary mt-3 w-full" @click="next()">Next</button>
                    </div>
                    <p class="mt-3 text-center"><button type="button" x-show="i > 0" @click="back()" class="font-ui text-sm font-semibold text-ink underline underline-offset-2">&larr; Back</button></p>
                </fieldset>
            </template>
            <template x-if="onForm">
                <div :class="touched && 'animate-fade-up'" class="mx-auto max-w-lg">
                    <p class="text-center font-display text-xl font-semibold text-[#111]">Where should we send your exclusive package deals?</p>
                    <div class="mt-3"><x-enquiry-form form-id="hero-quiz" form-name="hero_quiz" :quiz="true" :eager="true" submit-label="Send My Free Quote"/></div>
                    <p class="mt-2 text-center"><button type="button" @click="back()" class="font-ui text-sm font-semibold text-ink underline underline-offset-2">&larr; Back</button></p>
                </div>
            </template>
        </div>

        @if($home)
            <ul class="mt-5 flex flex-wrap items-center justify-center gap-x-6 gap-y-1 font-ui text-sm text-[#444]">
                <li class="inline-flex items-center gap-1.5"><x-icon name="shield" class="size-4 text-brand-gold"/> Fully Protected</li>
                <li class="inline-flex items-center gap-1.5"><svg class="size-4 text-brand-gold" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8L10 14.9l-5.2 2.7 1-5.8L1.5 7.7l5.9-.9z"/></svg> Trusted</li>
                <li class="inline-flex items-center gap-1.5"><x-icon name="phone" class="size-4 text-brand-gold"/> Real Support</li>
            </ul>
        @endif
    </div>
</section>
