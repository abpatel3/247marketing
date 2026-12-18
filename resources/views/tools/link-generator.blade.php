@extends('layouts.app')

@section('title', 'WhatsApp Link Generator - 247Marketing')

@section('content')
    {{-- Hero Banner --}}
    <section class="help-hero-bg -mt-20 pt-36 pb-14 sm:pt-40 sm:pb-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
            <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-bold tracking-tight text-brand-navy">
                WhatsApp <span class="text-brand-dark-green">Link Generator</span>
            </h1>
            <p class="mx-auto mt-3 max-w-xl text-sm sm:text-[15px] leading-relaxed text-brand-navy-muted">
                Follow three quick steps below to create a ready-to-share click-to-chat link with a pre-filled welcome message.
            </p>
        </div>
    </section>

    {{-- Link Generator Card Section --}}
    <section class="bg-white py-12 sm:py-16">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-190 rounded-[20px] border border-brand-border bg-white shadow-[0_12px_36px_rgba(0,59,82,0.06)]" data-aos="fade-up" data-aos-delay="100">
                {{-- Step 1: Enter Your WhatsApp Number --}}
                <div class="p-6 sm:p-8 border-b border-brand-border">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            1
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Enter Your WhatsApp Number <span class="font-normal text-brand-navy-muted/70">(required)</span>
                        </h2>
                    </div>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-12 gap-4">
                        <div class="sm:col-span-4">
                            <label for="wa-country" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Country
                            </label>
                            <select
                                id="wa-country"
                                class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none"
                            >
                                <option value="91" selected>India +91</option>
                                <option value="1">United States +1</option>
                                <option value="44">United Kingdom +44</option>
                                <option value="971">UAE +971</option>
                                <option value="65">Singapore +65</option>
                                <option value="61">Australia +61</option>
                                <option value="49">Germany +49</option>
                            </select>
                        </div>

                        <div class="sm:col-span-8">
                            <label for="wa-phone" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                                Phone number
                            </label>
                            <div class="flex items-center rounded-xl border border-brand-border bg-white overflow-hidden focus-within:border-brand-dark-green">
                                <span id="wa-dial-prefix" class="border-r border-brand-border bg-[#f8fafb] px-3.5 py-2.5 text-sm font-medium text-brand-navy-muted select-none">
                                    +91
                                </span>
                                <input
                                    id="wa-phone"
                                    type="tel"
                                    inputmode="numeric"
                                    value=""
                                    placeholder="8799313219"
                                    class="w-full px-3.5 py-2.5 text-sm text-brand-navy placeholder-brand-navy-muted/50 focus:outline-none"
                                >
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 2: Choose Template & Pre-Filled Message --}}
                <div class="p-6 sm:p-8 border-b border-brand-border space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            2
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Choose Template &amp; Pre-Filled Message
                        </h2>
                    </div>

                    <div>
                        <label for="wa-template" class="mb-1.5 block text-xs font-semibold text-brand-navy">
                            Message template <span class="font-normal text-brand-navy-muted/70">(optional)</span>
                        </label>
                        <select
                            id="wa-template"
                            class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-2.5 text-sm text-brand-navy focus:border-brand-dark-green focus:outline-none"
                        >
                            <option value="" selected>Select a message template (optional)</option>
                            <option value="Hi {name}! Thanks for your interest - do you have a couple of minutes to chat?">New lead follow-up</option>
                            <option value="Hello {name}, your order #{order_id} has been confirmed and will be shipped shortly.">Order confirmation</option>
                            <option value="Hi {name}, this is a quick reminder for your upcoming appointment on {date}.">Appointment reminder</option>
                            <option value="Hi team! I would like to learn more about your WhatsApp Business API plans.">Product inquiry</option>
                        </select>
                    </div>

                    <div class="relative">
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <label for="wa-message" class="block text-xs font-semibold text-brand-navy">
                                Pre-filled message <span class="font-normal text-brand-navy-muted/70">(optional)</span>
                            </label>
                            <button
                                id="wa-emoji-toggle"
                                type="button"
                                class="inline-flex items-center gap-1 rounded-lg border border-brand-border bg-[#f8fafb] px-2.5 py-1 text-xs font-medium text-brand-navy hover:border-[#b7e4c7] hover:bg-[#e9f8ef] transition-colors cursor-pointer"
                            >
                                <span aria-hidden="true">😊</span>
                                <span>Emoji</span>
                            </button>
                        </div>

                        <div
                            id="wa-emoji-picker"
                            class="hidden absolute right-0 top-9 z-30 shadow-xl rounded-2xl overflow-hidden border border-brand-border bg-white"
                        >
                            <emoji-picker
                                id="wa-emoji-element"
                                class="light"
                                style="--border-color: #e0e7ea; --indicator-color: #068245; --input-border-color: #e0e7ea; --button-hover-background: #e9f8ef; --num-columns: 8;"
                            ></emoji-picker>
                        </div>

                        <textarea
                            id="wa-message"
                            rows="3"
                            placeholder="Hi {name}! Thanks for your interest - do you have a couple of minutes to chat?"
                            class="w-full rounded-xl border border-brand-border bg-white px-3.5 py-3 text-sm leading-relaxed text-brand-navy placeholder-brand-navy-muted/50 focus:border-brand-dark-green focus:outline-none"
                        ></textarea>
                    </div>
                </div>

                {{-- Step 3: Preview & Copy Your Link --}}
                <div class="p-6 sm:p-8 bg-brand-mint/70 rounded-b-[20px] space-y-4">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-[#e9f8ef] text-xs font-bold text-brand-dark-green">
                            3
                        </span>
                        <h2 class="text-[15px] sm:text-base font-bold text-brand-navy">
                            Preview &amp; Copy Your Link
                        </h2>
                    </div>

                    {{-- WhatsApp Chat Preview --}}
                    <div class="rounded-xl border border-brand-border bg-white p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                        <div class="flex items-center gap-3 shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#00b65a] text-xs font-bold text-white">
                                247
                            </div>
                            <div>
                                <p id="wa-preview-number" class="text-sm font-bold text-brand-navy">
                                    +91 8799313219
                                </p>
                                <p class="text-[11px] text-brand-navy-muted">
                                    WhatsApp Chat Preview
                                </p>
                            </div>
                        </div>

                        <div id="wa-preview-message" class="flex-1 rounded-xl border border-[#ccefd9] bg-[#e9f8ef] px-4 py-3 text-[13px] leading-relaxed text-brand-navy">
                            Hi {name}! Thanks for your interest - do you have a couple of minutes to chat?
                        </div>
                    </div>

                    {{-- Generated Link & Actions --}}
                    <div class="rounded-xl border border-brand-border bg-white p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p id="wa-generated-link" class="min-w-0 flex-1 break-all text-xs sm:text-[13px] leading-relaxed text-brand-navy font-medium">
                            https://wa.me/918799313219?text=Hi%20%7Bname%7D!%20Thanks%20for%20your%20interest%20-%20do%20you%20have%20a%20couple%20of%20minutes%20to%20chat%3F
                        </p>
                        <div class="flex items-center gap-2.5 shrink-0">
                            <a
                                id="wa-open-chat"
                                href="https://wa.me/918799313219?text=Hi%20%7Bname%7D!%20Thanks%20for%20your%20interest%20-%20do%20you%20have%20a%20couple%20of%20minutes%20to%20chat%3F"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center rounded-lg border border-brand-border bg-white px-3.5 py-2 text-xs font-semibold text-brand-navy hover:border-brand-dark-green hover:text-brand-dark-green transition-colors"
                            >
                                <svg width="82" height="14" viewBox="0 0 82 14" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Open chat">
                                    <path d="M4.6495 10.1254C3.6775 10.1254 2.845 9.91385 2.152 9.49085C1.459 9.06335 0.92575 8.46935 0.55225 7.70885C0.18325 6.94835 -0.00124997 6.06635 -0.00124997 5.06285C-0.00124997 4.05935 0.18325 3.17735 0.55225 2.41685C0.92575 1.65635 1.459 1.0646 2.152 0.641601C2.845 0.214101 3.6775 0.000351429 4.6495 0.000351429C5.6215 0.000351429 6.454 0.214101 7.147 0.641601C7.8445 1.0646 8.37775 1.65635 8.74675 2.41685C9.12025 3.17735 9.307 4.05935 9.307 5.06285C9.307 6.06635 9.12025 6.94835 8.74675 7.70885C8.37775 8.46935 7.8445 9.06335 7.147 9.49085C6.454 9.91385 5.6215 10.1254 4.6495 10.1254ZM4.6495 8.5931C5.302 8.5976 5.84425 8.4536 6.27625 8.1611C6.71275 7.8686 7.039 7.45685 7.255 6.92585C7.4755 6.39485 7.58575 5.77385 7.58575 5.06285C7.58575 4.35185 7.4755 3.73535 7.255 3.21335C7.039 2.68685 6.71275 2.27735 6.27625 1.98485C5.84425 1.69235 5.302 1.5416 4.6495 1.5326C3.997 1.5281 3.45475 1.6721 3.02275 1.9646C2.59075 2.2571 2.2645 2.66885 2.044 3.19985C1.828 3.73085 1.72 4.35185 1.72 5.06285C1.72 5.77385 1.828 6.3926 2.044 6.9191C2.26 7.4411 2.584 7.84835 3.016 8.14085C3.4525 8.43335 3.997 8.5841 4.6495 8.5931ZM14.1538 10.1254C13.4428 10.1254 12.8466 9.9566 12.3651 9.6191C11.8836 9.2816 11.5213 8.8226 11.2783 8.2421C11.0353 7.6571 10.9138 7.00235 10.9138 6.27785C10.9138 5.54435 11.0353 4.88735 11.2783 4.30685C11.5213 3.72635 11.8768 3.2696 12.3448 2.9366C12.8173 2.5991 13.4001 2.43035 14.0931 2.43035C14.7816 2.43035 15.3778 2.5991 15.8818 2.9366C16.3903 3.2696 16.7841 3.72635 17.0631 4.30685C17.3421 4.88285 17.4816 5.53985 17.4816 6.27785C17.4816 7.00685 17.3443 7.6616 17.0698 8.2421C16.7953 8.8226 16.4083 9.2816 15.9088 9.6191C15.4093 9.9566 14.8243 10.1254 14.1538 10.1254ZM10.6371 13.1629V2.63285H12.0748V7.74935H12.2773V13.1629H10.6371ZM13.9041 8.66735C14.3271 8.66735 14.6758 8.5616 14.9503 8.3501C15.2248 8.1386 15.4273 7.85285 15.5578 7.49285C15.6928 7.12835 15.7603 6.72335 15.7603 6.27785C15.7603 5.83685 15.6928 5.43635 15.5578 5.07635C15.4228 4.71185 15.2136 4.42385 14.9301 4.21235C14.6466 3.99635 14.2866 3.88835 13.8501 3.88835C13.4361 3.88835 13.0986 3.9896 12.8376 4.1921C12.5766 4.3901 12.3831 4.6691 12.2571 5.0291C12.1356 5.3846 12.0748 5.80085 12.0748 6.27785C12.0748 6.75035 12.1356 7.1666 12.2571 7.5266C12.3831 7.8866 12.5788 8.16785 12.8443 8.37035C13.1143 8.56835 13.4676 8.66735 13.9041 8.66735ZM22.2837 10.1254C21.5457 10.1254 20.8977 9.9656 20.3397 9.6461C19.7817 9.3266 19.3452 8.88335 19.0302 8.31635C18.7197 7.74935 18.5644 7.09685 18.5644 6.35885C18.5644 5.56235 18.7174 4.8716 19.0234 4.2866C19.3294 3.6971 19.7547 3.24035 20.2992 2.91635C20.8437 2.59235 21.4737 2.43035 22.1892 2.43035C22.9452 2.43035 23.5864 2.6081 24.1129 2.9636C24.6439 3.3146 25.0377 3.81185 25.2942 4.45535C25.5507 5.09885 25.6474 5.8571 25.5844 6.7301H23.9712V6.1361C23.9667 5.3441 23.8272 4.76585 23.5527 4.40135C23.2782 4.03685 22.8462 3.8546 22.2567 3.8546C21.5907 3.8546 21.0957 4.0616 20.7717 4.4756C20.4477 4.8851 20.2857 5.48585 20.2857 6.27785C20.2857 7.01585 20.4477 7.58735 20.7717 7.99235C21.0957 8.39735 21.5682 8.59985 22.1892 8.59985C22.5897 8.59985 22.9339 8.5121 23.2219 8.3366C23.5144 8.1566 23.7394 7.89785 23.8969 7.56035L25.5034 8.04635C25.2244 8.70335 24.7924 9.2141 24.2074 9.5786C23.6269 9.9431 22.9857 10.1254 22.2837 10.1254ZM19.7727 6.7301V5.5016H24.7879V6.7301H19.7727ZM31.935 9.92285V6.41285C31.935 6.18335 31.9193 5.9291 31.8878 5.6501C31.8563 5.3711 31.782 5.10335 31.665 4.84685C31.5525 4.58585 31.3815 4.3721 31.152 4.2056C30.927 4.0391 30.621 3.95585 30.234 3.95585C30.027 3.95585 29.8223 3.9896 29.6198 4.0571C29.4173 4.1246 29.2328 4.2416 29.0663 4.4081C28.9043 4.5701 28.7738 4.7951 28.6748 5.0831C28.5758 5.3666 28.5263 5.7311 28.5263 6.1766L27.561 5.76485C27.561 5.14385 27.6803 4.58135 27.9188 4.07735C28.1618 3.57335 28.5173 3.17285 28.9853 2.87585C29.4533 2.57435 30.0293 2.4236 30.7133 2.4236C31.2533 2.4236 31.6988 2.5136 32.0498 2.6936C32.4008 2.8736 32.6798 3.1031 32.8868 3.3821C33.0938 3.6611 33.2468 3.9581 33.3458 4.2731C33.4448 4.5881 33.5078 4.88735 33.5348 5.17085C33.5663 5.44985 33.582 5.6771 33.582 5.8526V9.92285H31.935ZM26.8793 9.92285V2.63285H28.3305V4.8941H28.5263V9.92285H26.8793ZM41.2118 10.1254C40.4603 10.1254 39.8191 9.95885 39.2881 9.62585C38.7571 9.28835 38.3498 8.82935 38.0663 8.24885C37.7873 7.66835 37.6456 7.01135 37.6411 6.27785C37.6456 5.53085 37.7918 4.86935 38.0798 4.29335C38.3723 3.71285 38.7863 3.25835 39.3218 2.92985C39.8573 2.59685 40.4941 2.43035 41.2321 2.43035C42.0601 2.43035 42.7598 2.6396 43.3313 3.0581C43.9073 3.4721 44.2831 4.0391 44.4586 4.7591L42.8386 5.19785C42.7126 4.80635 42.5033 4.5026 42.2108 4.2866C41.9183 4.0661 41.5853 3.95585 41.2118 3.95585C40.7888 3.95585 40.4401 4.0571 40.1656 4.2596C39.8911 4.4576 39.6886 4.7321 39.5581 5.0831C39.4276 5.4341 39.3623 5.83235 39.3623 6.27785C39.3623 6.97085 39.5176 7.5311 39.8281 7.9586C40.1386 8.3861 40.5998 8.59985 41.2118 8.59985C41.6438 8.59985 41.9836 8.50085 42.2311 8.30285C42.4831 8.10485 42.6721 7.8191 42.7981 7.4456L44.4586 7.81685C44.2336 8.55935 43.8398 9.13085 43.2773 9.53135C42.7148 9.92735 42.0263 10.1254 41.2118 10.1254ZM50.8535 9.92285V6.41285C50.8535 6.18335 50.8377 5.9291 50.8062 5.6501C50.7747 5.3711 50.7005 5.10335 50.5835 4.84685C50.471 4.58585 50.3 4.3721 50.0705 4.2056C49.8455 4.0391 49.5395 3.95585 49.1525 3.95585C48.9455 3.95585 48.7407 3.9896 48.5382 4.0571C48.3357 4.1246 48.1512 4.2416 47.9847 4.4081C47.8227 4.5701 47.6922 4.7951 47.5932 5.0831C47.4942 5.3666 47.4447 5.7311 47.4447 6.1766L46.4795 5.76485C46.4795 5.14385 46.5987 4.58135 46.8372 4.07735C47.0802 3.57335 47.4357 3.17285 47.9037 2.87585C48.3717 2.57435 48.9477 2.4236 49.6317 2.4236C50.1717 2.4236 50.6172 2.5136 50.9682 2.6936C51.3192 2.8736 51.5982 3.1031 51.8052 3.3821C52.0122 3.6611 52.1652 3.9581 52.2642 4.2731C52.3632 4.5881 52.4262 4.88735 52.4532 5.17085C52.4847 5.44985 52.5005 5.6771 52.5005 5.8526V9.92285H50.8535ZM45.7977 9.92285V0.202851H47.249V5.31935H47.4447V9.92285H45.7977ZM56.3004 10.1254C55.7739 10.1254 55.3284 10.0264 54.9639 9.82835C54.5994 9.62585 54.3226 9.3581 54.1336 9.0251C53.9491 8.6921 53.8569 8.32535 53.8569 7.92485C53.8569 7.57385 53.9154 7.25885 54.0324 6.97985C54.1494 6.69635 54.3294 6.45335 54.5724 6.25085C54.8154 6.04385 55.1304 5.8751 55.5174 5.7446C55.8099 5.6501 56.1519 5.5646 56.5434 5.4881C56.9394 5.4116 57.3669 5.34185 57.8259 5.27885C58.2894 5.21135 58.7731 5.13935 59.2771 5.06285L58.6966 5.3936C58.7011 4.8896 58.5886 4.51835 58.3591 4.27985C58.1296 4.04135 57.7426 3.9221 57.1981 3.9221C56.8696 3.9221 56.5524 3.9986 56.2464 4.1516C55.9404 4.3046 55.7266 4.56785 55.6051 4.94135L54.1201 4.4756C54.3001 3.8591 54.6421 3.3641 55.1461 2.9906C55.6546 2.6171 56.3386 2.43035 57.1981 2.43035C57.8461 2.43035 58.4154 2.5361 58.9059 2.7476C59.4009 2.9591 59.7676 3.3056 60.0061 3.7871C60.1366 4.0436 60.2154 4.30685 60.2424 4.57685C60.2694 4.84235 60.2829 5.1326 60.2829 5.4476V9.92285H58.8586V8.34335L59.0949 8.59985C58.7664 9.12635 58.3816 9.51335 57.9406 9.76085C57.5041 10.0039 56.9574 10.1254 56.3004 10.1254ZM56.6244 8.82935C56.9934 8.82935 57.3084 8.7641 57.5694 8.6336C57.8304 8.5031 58.0374 8.34335 58.1904 8.15435C58.3479 7.96535 58.4536 7.7876 58.5076 7.6211C58.5931 7.4141 58.6404 7.17785 58.6494 6.91235C58.6629 6.64235 58.6696 6.4241 58.6696 6.2576L59.1691 6.4061C58.6786 6.4826 58.2579 6.5501 57.9069 6.6086C57.5559 6.6671 57.2544 6.72335 57.0024 6.77735C56.7504 6.82685 56.5276 6.8831 56.3341 6.9461C56.1451 7.0136 55.9854 7.09235 55.8549 7.18235C55.7244 7.27235 55.6231 7.37585 55.5511 7.49285C55.4836 7.60985 55.4499 7.7471 55.4499 7.9046C55.4499 8.0846 55.4949 8.24435 55.5849 8.38385C55.6749 8.51885 55.8054 8.62685 55.9764 8.70785C56.1519 8.78885 56.3679 8.82935 56.6244 8.82935ZM66.313 9.92285C65.8315 10.0129 65.359 10.0511 64.8955 10.0376C64.4365 10.0286 64.0247 9.94535 63.6602 9.78785C63.2957 9.62585 63.019 9.3716 62.83 9.0251C62.6635 8.7101 62.5757 8.38835 62.5667 8.05985C62.5577 7.73135 62.5532 7.3601 62.5532 6.9461V0.607851H64.1732V6.8516C64.1732 7.1441 64.1755 7.4006 64.18 7.6211C64.189 7.8416 64.2362 8.0216 64.3217 8.1611C64.4837 8.4311 64.7425 8.58185 65.098 8.61335C65.4535 8.64485 65.8585 8.62685 66.313 8.55935V9.92285ZM61.2302 3.9086V2.63285H66.313V3.9086H61.2302ZM71.5282 6.30485V5.0291H79.2097L77.3872 3.2066L78.1634 2.43035L81.4034 5.67035L78.1634 8.91035L77.3872 8.1341L79.2164 6.30485H71.5282Z" fill="#003B52"/>
                                </svg>
                            </a>
                            <button
                                id="wa-copy-link"
                                type="button"
                                class="inline-flex items-center justify-center rounded-lg bg-brand-dark-green px-4 py-2 text-xs font-semibold text-white hover:bg-[#056d39] transition-colors cursor-pointer"
                            >
                                Copy Link
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const countrySelect = document.getElementById('wa-country');
            const dialPrefix = document.getElementById('wa-dial-prefix');
            const phoneInput = document.getElementById('wa-phone');
            const templateSelect = document.getElementById('wa-template');
            const messageInput = document.getElementById('wa-message');
            const emojiToggle = document.getElementById('wa-emoji-toggle');
            const emojiPicker = document.getElementById('wa-emoji-picker');
            const emojiElement = document.getElementById('wa-emoji-element');
            const previewNumber = document.getElementById('wa-preview-number');
            const previewMessage = document.getElementById('wa-preview-message');
            const generatedLink = document.getElementById('wa-generated-link');
            const openChatLink = document.getElementById('wa-open-chat');
            const copyButton = document.getElementById('wa-copy-link');

            function updateLink() {
                const countryCode = countrySelect.value;
                const cleanPhone = phoneInput.value.replace(/\D/g, '');
                const message = messageInput.value;

                dialPrefix.textContent = '+' + countryCode;
                previewNumber.textContent = cleanPhone
                    ? '+' + countryCode + ' ' + cleanPhone
                    : '+' + countryCode + ' XXXXXXXXXX';
                previewMessage.textContent = message.trim()
                    ? message
                    : 'Your pre-filled WhatsApp message will appear here...';

                if (!cleanPhone) {
                    generatedLink.textContent = 'Enter your WhatsApp number above to generate your link';
                    generatedLink.classList.add('text-brand-navy-muted/70');
                    generatedLink.classList.remove('text-brand-navy');
                    openChatLink.href = '#';
                    openChatLink.classList.add('pointer-events-none', 'opacity-50');
                    return;
                }

                const baseUrl = 'https://wa.me/' + countryCode + cleanPhone;
                const fullUrl = message.trim()
                    ? baseUrl + '?text=' + encodeURIComponent(message)
                    : baseUrl;

                generatedLink.textContent = fullUrl;
                generatedLink.classList.remove('text-brand-navy-muted/70');
                generatedLink.classList.add('text-brand-navy');
                openChatLink.href = fullUrl;
                openChatLink.classList.remove('pointer-events-none', 'opacity-50');
            }

            countrySelect.addEventListener('change', updateLink);
            phoneInput.addEventListener('input', updateLink);
            messageInput.addEventListener('input', updateLink);

            templateSelect.addEventListener('change', function () {
                if (templateSelect.value !== '') {
                    messageInput.value = templateSelect.value;
                } else {
                    messageInput.value = '';
                }
                updateLink();
            });

            emojiToggle.addEventListener('click', function (e) {
                e.stopPropagation();
                emojiPicker.classList.toggle('hidden');
            });

            if (emojiElement) {
                emojiElement.addEventListener('emoji-click', function (event) {
                    const emoji = event.detail?.unicode || '';
                    if (!emoji) return;

                    const start = messageInput.selectionStart ?? messageInput.value.length;
                    const end = messageInput.selectionEnd ?? messageInput.value.length;
                    const val = messageInput.value;

                    messageInput.value = val.slice(0, start) + emoji + val.slice(end);
                    messageInput.focus();
                    messageInput.setSelectionRange(start + emoji.length, start + emoji.length);
                    emojiPicker.classList.add('hidden');
                    updateLink();
                });
            }

            document.addEventListener('click', function (e) {
                if (!emojiPicker.contains(e.target) && e.target !== emojiToggle) {
                    emojiPicker.classList.add('hidden');
                }
            });

            copyButton.addEventListener('click', function () {
                const cleanPhone = phoneInput.value.replace(/\D/g, '');
                if (!cleanPhone) {
                    phoneInput.focus();
                    return;
                }
                const url = generatedLink.textContent.trim();
                navigator.clipboard.writeText(url).then(function () {
                    const originalText = copyButton.textContent;
                    copyButton.textContent = 'Copied!';
                    setTimeout(function () {
                        copyButton.textContent = originalText;
                    }, 1800);
                });
            });

            updateLink();
        });
    </script>
@endsection
