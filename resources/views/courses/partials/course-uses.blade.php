{{-- Course Uses & Career Benefits Section --}}
<section id="course-uses" class="py-14 sm:py-20 bg-[#FAFAFA] relative border-t border-slate-200/60">
    <div class="w-full max-w-[1360px] mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-[6px] bg-[#EAF7EE] border border-emerald-200/80 text-[#00A651] text-[11px] font-bold uppercase tracking-wider mb-3">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                <span>Course Uses &amp; Benefits</span>
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold font-heading text-[#111111]">
                {{ $courseName ?? 'Course' }} Uses
            </h2>
            <div class="w-12 h-1 bg-[#F58220] rounded-full mx-auto mt-3"></div>
            <p class="text-xs sm:text-sm text-[#555555] mt-3 leading-relaxed">
                {{ $usesSubtitle ?? 'Discover where you can apply your skills and verified certificate for career growth.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- 1. Government Jobs -->
            <div class="p-6 sm:p-7 rounded-[6px] bg-white border border-slate-200/90 shadow-md hover:shadow-lg transition-all space-y-4">
                <div class="w-12 h-12 rounded-[6px] bg-[#FFF3EB] text-[#F58220] flex items-center justify-center">
                    <i data-lucide="landmark" class="w-6 h-6"></i>
                </div>
                <div class="space-y-2">
                    <h3 class="text-base font-extrabold text-[#111111] font-heading">Government Jobs Use</h3>
                    <p class="text-xs sm:text-sm text-[#555555] leading-relaxed">
                        {{ $govtUse ?? 'Useful for government vacancies, clerical exams, data entry, and computer operator eligibility requirements.' }}
                    </p>
                </div>
            </div>

            <!-- 2. Freelancing & Self-Employment -->
            <div class="p-6 sm:p-7 rounded-[6px] bg-white border border-slate-200/90 shadow-md hover:shadow-lg transition-all space-y-4">
                <div class="w-12 h-12 rounded-[6px] bg-[#EAF7EE] text-[#00A651] flex items-center justify-center">
                    <i data-lucide="laptop" class="w-6 h-6"></i>
                </div>
                <div class="space-y-2">
                    <h3 class="text-base font-extrabold text-[#111111] font-heading">Freelancing Use</h3>
                    <p class="text-xs sm:text-sm text-[#555555] leading-relaxed">
                        {{ $freelanceUse ?? 'Work independently from home on Fiverr, Upwork, or local client projects and earn on your own schedule.' }}
                    </p>
                </div>
            </div>

            <!-- 3. Private & Corporate Sector -->
            <div class="p-6 sm:p-7 rounded-[6px] bg-white border border-slate-200/90 shadow-md hover:shadow-lg transition-all space-y-4">
                <div class="w-12 h-12 rounded-[6px] bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center">
                    <i data-lucide="building-2" class="w-6 h-6"></i>
                </div>
                <div class="space-y-2">
                    <h3 class="text-base font-extrabold text-[#111111] font-heading">Private &amp; Corporate Jobs</h3>
                    <p class="text-xs sm:text-sm text-[#555555] leading-relaxed">
                        {{ $corporateUse ?? 'Boost employability across offices, MNCs, startups, schools, and businesses with practical project experience.' }}
                    </p>
                </div>
            </div>

            <!-- 4. Valid & Recognized Certificate -->
            <div class="p-6 sm:p-7 rounded-[6px] bg-white border border-slate-200/90 shadow-md hover:shadow-lg transition-all space-y-4">
                <div class="w-12 h-12 rounded-[6px] bg-[#EAF7EE] text-[#00A651] flex items-center justify-center">
                    <i data-lucide="award" class="w-6 h-6"></i>
                </div>
                <div class="space-y-2">
                    <h3 class="text-base font-extrabold text-[#111111] font-heading">Valid Certificate</h3>
                    <p class="text-xs sm:text-sm text-[#555555] leading-relaxed">
                        {{ $certificateUse ?? 'Receive an ISO 9001:2015 certified & verifiable DigiCoders Academy certificate valid for government and private jobs.' }}
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>
