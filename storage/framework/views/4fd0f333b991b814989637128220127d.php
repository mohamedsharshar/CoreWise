<footer class="bg-[#0B1A1E] text-slate-300 pt-20 pb-10">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 mb-16">
            <div class="lg:col-span-2">
                <div class="flex items-center gap-2 mb-6">
                    <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-bold text-xl">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>
                    <span class="font-black text-2xl tracking-tight text-white">HR <span class="text-primary">Genie</span></span>
                </div>
                <p class="text-slate-400 leading-relaxed mb-8 max-w-sm text-sm"><?php echo e(__('home.footer.description')); ?></p>
                <div class="flex gap-3">
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all text-slate-400">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all text-slate-400">
                        <i class="fa-brands fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all text-slate-400">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-primary hover:border-primary hover:text-white transition-all text-slate-400">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-white font-bold mb-6 text-lg"><?php echo e(__('home.footer.product')); ?></h4>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="<?php echo e(route('solutions.show', ['page' => 'payroll'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.payroll')); ?></a></li>
                    <li><a href="<?php echo e(route('solutions.show', ['page' => 'attendance'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.attendance')); ?></a></li>
                    <li><a href="<?php echo e(route('solutions.show', ['page' => 'ats'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.ats')); ?></a></li>
                    <li><a href="<?php echo e(route('solutions.show', ['page' => 'mobile'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.mobile_app')); ?></a></li>
                    <li><a href="<?php echo e(route('solutions.show', ['page' => 'performance'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.performance')); ?></a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-6 text-lg"><?php echo e(__('home.footer.resources')); ?></h4>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="<?php echo e(route('resources.show', ['page' => 'blog'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.blog')); ?></a></li>
                    <li><a href="<?php echo e(route('help')); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.help_center')); ?></a></li>
                    <li><a href="<?php echo e(route('resources.show', ['page' => 'regulations'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.regulations')); ?></a></li>
                    <li><a href="<?php echo e(route('resources.show', ['page' => 'guides'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.user_guide')); ?></a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold mb-6 text-lg"><?php echo e(__('home.footer.company')); ?></h4>
                <ul class="space-y-4 text-sm font-medium">
                    <li><a href="<?php echo e(route('company.show', ['page' => 'about'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.about')); ?></a></li>
                    <li><a href="<?php echo e(route('company.show', ['page' => 'contact'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.contact')); ?></a></li>
                    <li><a href="<?php echo e(route('careers.index')); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.careers')); ?></a></li>
                    <li><a href="<?php echo e(route('company.show', ['page' => 'partners'])); ?>" class="text-slate-400 hover:text-primary transition-colors inline-flex items-center gap-2"><i class="fa-solid fa-angle-<?php echo e(app()->getLocale() == 'ar' ? 'right' : 'left'); ?> text-[10px] text-primary"></i> <?php echo e(__('home.footer.partners')); ?></a></li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-slate-500 text-sm font-medium">© <?php echo e(date('Y')); ?> HR Genie. <?php echo e(__('home.footer.rights')); ?></p>
            <div class="flex gap-6 text-sm font-medium">
                <a href="<?php echo e(route('terms')); ?>" class="text-slate-500 hover:text-white transition-colors"><?php echo e(__('home.footer.terms')); ?></a>
                <a href="<?php echo e(route('privacy')); ?>" class="text-slate-500 hover:text-white transition-colors"><?php echo e(__('home.footer.privacy')); ?></a>
                <a href="<?php echo e(route('security')); ?>" class="text-slate-500 hover:text-white transition-colors"><?php echo e(__('home.footer.security')); ?></a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH C:\laragon_old\www\HR-Genie\web\resources\views/components/public-footer.blade.php ENDPATH**/ ?>