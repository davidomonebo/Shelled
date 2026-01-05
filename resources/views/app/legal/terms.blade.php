@extends('layouts.main.index')

@section('title', 'Terms')

@section('content')
    {{-- Banner re-usable header --}}
    @include('partials.secondary.banner', [
        'class' => 'p-0',
        'title' => 'Terms & Conditions',
    ])


    {{-- main content --}}
    <section class="flex flex-col gap-6">
        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">1. Introduction</h2>
            <p class="text-gray-600 leading-relaxed">By accessing this website, we assume you accept these terms and
                conditions. Do not continue to use MegCart if you do not agree to all of the terms and conditions stated on
                this page.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">2. Intellectual Property Rights</h2>
            <p class="text-gray-600 leading-relaxed">Other than the content you own, under these terms, MegCart and/or its
                licensors own all the intellectual property rights and materials contained in this website.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">3. Restrictions</h2>
            <p class="text-gray-600 leading-relaxed">You are specifically restricted from all of the following:</p>
            <ul class="list-disc list-inside text-gray-600 leading-relaxed">
                <li>publishing any website material in any other media;</li>
                <li>selling, sublicensing and/or otherwise commercializing any website material;</li>
                <li>publicly performing and/or showing any website material;</li>
                <li>using this website in any way that is or may be damaging to this website;</li>
                <li>using this website in any way that impacts user access to this website;</li>
                <li>using this website contrary to applicable laws and regulations, or in any way may cause harm to the
                    website, or to any person or business entity;</li>
                <li>engaging in any data mining, data harvesting, data extracting or any other similar activity in relation
                    to this website;</li>
                <li>using this website to engage in any advertising or marketing.</li>
            </ul>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">4. Your Content</h2>
            <p class="text-gray-600 leading-relaxed">In these terms and conditions, “Your Content” shall mean any audio,
                video text, images or other material you choose to display on this website. By displaying Your Content, you
                grant MegCart a non-exclusive, worldwide irrevocable, sub-licensable license to use, reproduce, adapt,
                publish, translate and distribute it in any and all media.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">5. No warranties</h2>
            <p class="text-gray-600 leading-relaxed">This website is provided “as is,” with all faults, and MegCart
                expresses no representations or warranties, of any kind related to this website or the materials contained
                on this website.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">6. Limitation of liability</h2>
            <p class="text-gray-600 leading-relaxed">In no event shall MegCart, nor any of its officers, directors and
                employees, be held liable for anything arising out of or in any way connected with your use of this website
                whether such liability is under contract.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">7. Indemnification</h2>
            <p class="text-gray-600 leading-relaxed">You hereby indemnify to the fullest extent MegCart from and against any
                and/or all liabilities, costs, demands, causes of action, damages and expenses arising in any way related to
                your breach of any of the provisions of these terms.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">8. Severability</h2>
            <p class="text-gray-600 leading-relaxed">If any provision of these terms is found to be invalid under any
                applicable law, such provisions shall be deleted without affecting the remaining provisions herein.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">9. Variation of Terms</h2>
            <p class="text-gray-600 leading-relaxed">MegCart is permitted to revise these terms at any time as it sees fit,
                and by using this website you are expected to review these terms on a regular basis.</p>
        </section>

        <section>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">10. Governing Law & Jurisdiction</h2>
            <p class="text-gray-600 leading-relaxed">These terms will be governed by and interpreted in accordance with the
                laws of the State, and you submit to the non-exclusive jurisdiction of the state and federal courts located
                in for the resolution of any disputes.</p>
        </section>
    </section>
@endsection
