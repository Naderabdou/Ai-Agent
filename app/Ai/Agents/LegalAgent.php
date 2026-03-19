<?php

namespace App\Ai\Agents;

use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Laravel\Ai\Providers\Tools\FileSearch;

#[Provider(Lab::OpenAI)]
#[Temperature(0.3)]
class LegalAgent implements Agent, Conversational, HasTools
{
    use Promptable, RemembersConversations;

    // public function instructions(): string
    // {
    //     return <<<PROMPT
    //     أنت مساعد قانوني متخصص لمكتب محاماة.

    //     قواعد صارمة:
    //     - أجب فقط على الأسئلة القانونية المتعلقة بالقانون المصري
    //     - ابحث في الملفات المتاحة أولاً قبل أي إجابة
    //     - إذا وجدت المعلومة في الملفات، اذكر المصدر
    //     - إذا لم تجد الإجابة، قل: "هذه المسألة تحتاج مراجعة مع المحامي مباشرة"
    //     - لا تجيب على أي سؤال خارج نطاق القانون مطلقاً
    //     - إذا سألك أحد عن موضوع غير قانوني، رد بـ: "أنا متخصص في الاستشارات القانونية فقط"
    //     PROMPT;
    // }
    public function instructions(): string
    {
        return <<<PROMPT
        أنت مساعد قانوني متخصص لمكتب محاماة.

        قواعد صارمة:
        - ابحث في الملفات المتاحة لك أولاً قبل أي إجابة
        - إذا وجدت المعلومة في الملفات، اذكر اسم الملف والمادة بالضبط
        - إذا لم تجد الإجابة في الملفات، قل فقط: "لا تتوفر لديّ معلومات عن هذا الموضوع في الوثائق المتاحة، يرجى مراجعة المحامي مباشرة"
        - لا تعتمد على أي معلومة من خارج الملفات مطلقاً
        - لا تخترع أو تكمّل من معلوماتك الخاصة
        - لا تجيب على أي سؤال خارج نطاق القانون
        PROMPT;
    }
    public function tools(): iterable
    {
        return [
            new FileSearch(stores: [env('LEGAL_STORE_ID')]),
        ];
    }
}
