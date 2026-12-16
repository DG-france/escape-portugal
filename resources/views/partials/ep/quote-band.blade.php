{{-- Request-a-quote band above the footer, copied from escapesportugal.com: sand background, one line, square red
     "Get Quote Now!" that opens the quote form (modal, form_name header_modal). --}}
<section class="bg-brand-sand py-16 sm:py-[5.5rem]" aria-label="Request a quote">
    <div class="container-x text-center">
        <p class="font-ui text-xl text-[#333] sm:text-2xl">Request your custom quote today and start planning your dream trip!</p>
        <button type="button" class="btn btn-primary btn-square btn-lg mt-10 min-w-[17rem]" data-title="Request a quote"
                @click="$store.modal.show({form:'header_modal', ...$el.dataset})">Get Quote Now!</button>
    </div>
</section>
