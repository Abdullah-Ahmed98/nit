<?php

namespace App\Support;

/**
 * CMS-ready content for the Athos template replica.
 *
 * The page structure (markup, styling, layout) lives in the verbatim
 * Blade views under resources/views/pages; this class holds the
 * site-wide, content-driven data that is rendered into those pages
 * (navigation, FAQ answers, calculator defaults).
 */
class SiteContent
{
    /**
     * Main navigation links (desktop & phone variants).
     *
     * @return array<int, array{label: string, url: string}>
     */
    public static function nav(): array
    {
        return [
            ['label' => 'Case Studies', 'url' => '/cases'],
            ['label' => 'Experience', 'url' => '/#experience'],
            ['label' => 'Blog', 'url' => '/#blog'],
            ['label' => 'FAQ', 'url' => '/#faq'],
            ['label' => 'Proposal', 'url' => '/proposal'],
            ['label' => 'Calculator', 'url' => '/calculator'],
        ];
    }

    /**
     * FAQ answers for the home page accordion. The `answer` values are
     * rendered verbatim into the rich-text answer block.
     *
     * @return array<int, array{question: string, answer: string}>
     */
    public static function faqs(): array
    {
        $link = fn (string $href, string $text): string => sprintf(
            '<a class="framer-text" href="%s" style="--framer-link-text-color:rgb(0, 153, 255);--framer-link-text-decoration:underline" target="_blank" rel="noopener">%s</a>',
            $href,
            $text
        );

        return [
            [
                'question' => 'What is your design process?',
                'answer' => 'My design process typically involves four key phases: research, design, prototype, and test. In the research phase, I gather insights about the user and their needs. In the design phase, I create wireframes and visual designs that meet those needs. In the prototype phase, I create interactive models of the design for testing. In the test phase, I collect feedback from users to refine the design.',
            ],
            [
                'question' => 'What tools and software do you use for UX design?',
                'answer' => 'I use a variety of tools and software, depending on the project and the needs of the client. Some of the most common tools I use include Figma, Framer, Adobe Creative Suite, and user testing platforms like '
                    .$link('http://usertesting.com/', 'UserTesting.com').', '
                    .$link('https://www.smartlook.com/?_ak=ZBDJ7n2e3', 'Smartlook').', '
                    .$link('https://www.hotjar.com/?utm_source=Nicey&utm_medium=partner&utm_campaign=agency-partner', 'Hotjar')
                    .' and Optimal Workshop.',
            ],
            [
                'question' => 'How do you measure the success of your UX designs?',
                'answer' => 'I measure the success of my UX designs through a combination of user feedback, analytics, and business goals. I track metrics like engagement, conversion rates, and user satisfaction to determine how well the design is performing. I also conduct user testing and collect feedback to understand how users are interacting with the design and identify areas for improvement. Ultimately, the success of a UX design should be tied to the goals of the project and the needs of the user.',
            ],
        ];
    }

    /**
     * Calculator configuration used to seed the interactive widget.
     *
     * @return array<string, mixed>
     */
    public static function calculator(): array
    {
        return [
            'base_price' => 100,
            'quantity_defaults' => ['quantity1' => 1, 'quantity5' => 1],
            'plan_base' => ['Informational' => 2000, 'E-commerce' => 6000],
            'defaults' => [
                'featureToggle1' => 1, // Number of Pages (locked ON)
                'featureToggle2' => 0, // Site Planning
                'featureToggle3' => 0, // Onsite Optimization
                'featureToggle4' => 0, // Content Migration
                'featureToggle5' => 0, // Motion Graphics (qty stepper)
                'featureToggle6' => 0, // Motion Graphics
                'plan' => 'Informational',
            ],
        ];
    }
}
