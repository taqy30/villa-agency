<?php

namespace App\Console\Commands;

use App\Models\SiteSetting;
use App\Models\ContactSetting;
use App\Models\PropertiesPageSetting;
use App\Services\TranslationService;
use Illuminate\Console\Command;

class PopulateEnglishTranslations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translate:populate-en';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate English translations for existing Indonesian text';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to populate English translations...');
        $translationService = app(TranslationService::class);
        
        // Process SiteSetting
        $siteSetting = SiteSetting::first();
        if ($siteSetting) {
            $this->info('Processing SiteSetting...');
            $updated = false;
            
            // Simple fields
            $fields = [
                'featured_badge', 'featured_title',
                'video_badge', 'video_title',
                'best_deal_badge', 'best_deal_title',
            ];
            
            foreach ($fields as $field) {
                $idField = $field . '_id';
                $enField = $field . '_en';
                
                $idValue = $siteSetting->getAttribute($idField);
                $enValue = $siteSetting->getAttribute($enField);
                
                if (!empty($idValue) && trim($idValue) !== '' && (empty($enValue) || trim($enValue) === '' || $enValue === null)) {
                    try {
                        $translated = $translationService->translateToEnglish($idValue);
                        if ($translated && !empty(trim($translated)) && $translated !== $idValue) {
                            $siteSetting->setAttribute($enField, $translated);
                            $updated = true;
                            $this->line("  ✓ Translated {$field}: '{$idValue}' -> '{$translated}'");
                        } else {
                            $this->warn("  ✗ Translation failed or returned same for {$field}");
                        }
                    } catch (\Exception $e) {
                        $this->warn("  ✗ Failed to translate {$field}: " . $e->getMessage());
                    }
                }
            }
            
            // Carousel slides
            $carouselSlides = $siteSetting->carousel_slides;
            if (is_array($carouselSlides)) {
                foreach ($carouselSlides as $index => $slide) {
                    // Category
                    if (!empty($slide['category_id']) && (empty($slide['category_en']) || trim($slide['category_en']) === '')) {
                        try {
                            $translated = $translationService->translateToEnglish($slide['category_id']);
                            if ($translated && !empty(trim($translated)) && $translated !== $slide['category_id']) {
                                $carouselSlides[$index]['category_en'] = $translated;
                                $updated = true;
                                $this->line("  ✓ Translated carousel slide {$index} category");
                            }
                        } catch (\Exception $e) {
                            $this->warn("  ✗ Failed to translate carousel slide {$index} category");
                        }
                    }
                    
                    // Headline
                    if (!empty($slide['headline_id']) && (empty($slide['headline_en']) || trim($slide['headline_en']) === '')) {
                        try {
                            $translated = $translationService->translateToEnglish($slide['headline_id']);
                            if ($translated && !empty(trim($translated)) && $translated !== $slide['headline_id']) {
                                $carouselSlides[$index]['headline_en'] = $translated;
                                $updated = true;
                                $this->line("  ✓ Translated carousel slide {$index} headline");
                            }
                        } catch (\Exception $e) {
                            $this->warn("  ✗ Failed to translate carousel slide {$index} headline");
                        }
                    }
                }
                if ($updated) {
                    $siteSetting->carousel_slides = $carouselSlides;
                }
            }
            
            // Featured questions
            $featuredQuestions = $siteSetting->featured_questions;
            if (is_array($featuredQuestions)) {
                foreach ($featuredQuestions as $index => $faq) {
                    // Title
                    if (!empty($faq['title_id']) && (empty($faq['title_en']) || trim($faq['title_en']) === '')) {
                        try {
                            $translated = $translationService->translateToEnglish($faq['title_id']);
                            if ($translated && !empty(trim($translated)) && $translated !== $faq['title_id']) {
                                $featuredQuestions[$index]['title_en'] = $translated;
                                $updated = true;
                                $this->line("  ✓ Translated featured question {$index} title");
                            }
                        } catch (\Exception $e) {
                            $this->warn("  ✗ Failed to translate featured question {$index} title");
                        }
                    }
                    
                    // Content
                    if (!empty($faq['content_id']) && (empty($faq['content_en']) || trim($faq['content_en']) === '')) {
                        try {
                            $translated = $translationService->translateToEnglish($faq['content_id']);
                            if ($translated && !empty(trim($translated)) && $translated !== $faq['content_id']) {
                                $featuredQuestions[$index]['content_en'] = $translated;
                                $updated = true;
                                $this->line("  ✓ Translated featured question {$index} content");
                            }
                        } catch (\Exception $e) {
                            $this->warn("  ✗ Failed to translate featured question {$index} content");
                        }
                    }
                }
                if ($updated) {
                    $siteSetting->featured_questions = $featuredQuestions;
                }
            }
            
            // Featured info items
            $featuredInfoItems = $siteSetting->featured_info_items;
            if (is_array($featuredInfoItems)) {
                foreach ($featuredInfoItems as $index => $info) {
                    // Title
                    if (!empty($info['title_id']) && (empty($info['title_en']) || trim($info['title_en']) === '')) {
                        try {
                            $translated = $translationService->translateToEnglish($info['title_id']);
                            if ($translated && !empty(trim($translated)) && $translated !== $info['title_id']) {
                                $featuredInfoItems[$index]['title_en'] = $translated;
                                $updated = true;
                                $this->line("  ✓ Translated featured info item {$index} title");
                            }
                        } catch (\Exception $e) {
                            $this->warn("  ✗ Failed to translate featured info item {$index} title");
                        }
                    }
                    
                    // Subtitle
                    if (!empty($info['subtitle_id']) && (empty($info['subtitle_en']) || trim($info['subtitle_en']) === '')) {
                        try {
                            $translated = $translationService->translateToEnglish($info['subtitle_id']);
                            if ($translated && !empty(trim($translated)) && $translated !== $info['subtitle_id']) {
                                $featuredInfoItems[$index]['subtitle_en'] = $translated;
                                $updated = true;
                                $this->line("  ✓ Translated featured info item {$index} subtitle");
                            }
                        } catch (\Exception $e) {
                            $this->warn("  ✗ Failed to translate featured info item {$index} subtitle");
                        }
                    }
                }
                if ($updated) {
                    $siteSetting->featured_info_items = $featuredInfoItems;
                }
            }
            
            if ($updated) {
                $siteSetting->save();
                $this->info('✓ SiteSetting updated successfully!');
            } else {
                $this->info('  No updates needed for SiteSetting');
            }
        }
        
        // Process ContactSetting
        $contactSetting = ContactSetting::first();
        if ($contactSetting) {
            $this->info('Processing ContactSetting...');
            $updated = false;
            
            $fields = ['contact_badge', 'contact_title', 'contact_description'];
            
            foreach ($fields as $field) {
                $idField = $field . '_id';
                $enField = $field . '_en';
                
                $idValue = $contactSetting->getAttribute($idField);
                $enValue = $contactSetting->getAttribute($enField);
                
                if (!empty($idValue) && trim($idValue) !== '' && (empty($enValue) || trim($enValue) === '' || $enValue === null)) {
                    try {
                        $translated = $translationService->translateToEnglish($idValue);
                        if ($translated && !empty(trim($translated)) && $translated !== $idValue) {
                            $contactSetting->setAttribute($enField, $translated);
                            $updated = true;
                            $this->line("  ✓ Translated {$field}: '{$idValue}' -> '{$translated}'");
                        } else {
                            $this->warn("  ✗ Translation failed or returned same for {$field}");
                        }
                    } catch (\Exception $e) {
                        $this->warn("  ✗ Failed to translate {$field}: " . $e->getMessage());
                    }
                }
            }
            
            if ($updated) {
                $contactSetting->save();
                $this->info('✓ ContactSetting updated successfully!');
            } else {
                $this->info('  No updates needed for ContactSetting');
            }
        }
        
        // Process PropertiesPageSetting
        $propertiesPageSetting = PropertiesPageSetting::first();
        if ($propertiesPageSetting) {
            $this->info('Processing PropertiesPageSetting...');
            $updated = false;
            
            $fields = ['breadcrumb_text', 'title_text'];
            
            foreach ($fields as $field) {
                $idField = $field . '_id';
                $enField = $field . '_en';
                
                $idValue = $propertiesPageSetting->getAttribute($idField);
                $enValue = $propertiesPageSetting->getAttribute($enField);
                
                if (!empty($idValue) && trim($idValue) !== '' && (empty($enValue) || trim($enValue) === '' || $enValue === null)) {
                    try {
                        $translated = $translationService->translateToEnglish($idValue);
                        if ($translated && !empty(trim($translated)) && $translated !== $idValue) {
                            $propertiesPageSetting->setAttribute($enField, $translated);
                            $updated = true;
                            $this->line("  ✓ Translated {$field}: '{$idValue}' -> '{$translated}'");
                        } else {
                            $this->warn("  ✗ Translation failed or returned same for {$field}");
                        }
                    } catch (\Exception $e) {
                        $this->warn("  ✗ Failed to translate {$field}: " . $e->getMessage());
                    }
                }
            }
            
            if ($updated) {
                $propertiesPageSetting->save();
                $this->info('✓ PropertiesPageSetting updated successfully!');
            } else {
                $this->info('  No updates needed for PropertiesPageSetting');
            }
        }
        
        $this->info('Done! All English translations have been populated.');
        return 0;
    }
}
