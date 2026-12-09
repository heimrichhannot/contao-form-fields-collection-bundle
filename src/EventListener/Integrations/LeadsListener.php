<?php

namespace HeimrichHannot\FormFieldsCollectionBundle\EventListener\Integrations;

use Contao\Date;
use HeimrichHannot\FormFieldsCollectionBundle\FrontendWidget\DateTimeWidget;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Terminal42\LeadsBundle\Event\FormDataLabelEvent;
use Terminal42\LeadsBundle\Event\FormDataValueEvent;

class LeadsListener
{
    #[AsEventListener]
    public function onFormDataValueEvent(FormDataValueEvent $event): void
    {
        if (DateTimeWidget::TYPE !== $event->getField()['type']) {
            return;
        }

        $value = $event->getValue();
        if (!\is_scalar($value) || '' === trim((string) $value)) {
            $event->stopPropagation();

            return;
        }

        $format = match ($event->getField()['dateTimeType']) {
            'date' => Date::getNumericDateFormat(),
            'time' => Date::getNumericTimeFormat(),
            default => null,
        };

        if (null === $format) {
            $event->stopPropagation();

            return;
        }

        try {
            $event->setValue((new Date((string) $value, $format))->tstamp);
        } catch (\Exception) {
        }

        $event->stopPropagation();
    }

    #[AsEventListener]
    public function onFormDataLabelEvent(FormDataLabelEvent $event): void
    {
        if (DateTimeWidget::TYPE !== $event->getField()['type']) {
            return;
        }

        $value = $event->getValue();
        if (!is_numeric($value)) {
            $event->stopPropagation();

            return;
        }

        $format = match ($event->getField()['dateTimeType']) {
            'date' => Date::getNumericDateFormat(),
            'time' => Date::getNumericTimeFormat(),
            default => null,
        };

        if (null === $format) {
            $event->stopPropagation();

            return;
        }

        try {
            $event->setLabel(Date::parse($format, (int) $value));
        } catch (\Exception) {
        }

        $event->stopPropagation();
    }
}
