<?php

declare(strict_types=1);

namespace Docker\API\Normalizer;

use Docker\API\Runtime\Normalizer\CheckArray;
use Docker\API\Runtime\Normalizer\ValidatorTrait;
use Docker\API\Runtime\Reference;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ServiceSpecModeReplicatedJobNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \Docker\API\Model\ServiceSpecModeReplicatedJob::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \Docker\API\Model\ServiceSpecModeReplicatedJob::class === $data::class;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\API\Model\ServiceSpecModeReplicatedJob();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('MaxConcurrent', $data) && null !== $data['MaxConcurrent']) {
            $object->setMaxConcurrent($data['MaxConcurrent']);
            unset($data['MaxConcurrent']);
        } elseif (\array_key_exists('MaxConcurrent', $data) && null === $data['MaxConcurrent']) {
            $object->setMaxConcurrent(null);
            unset($data['MaxConcurrent']);
        }
        if (\array_key_exists('TotalCompletions', $data) && null !== $data['TotalCompletions']) {
            $object->setTotalCompletions($data['TotalCompletions']);
            unset($data['TotalCompletions']);
        } elseif (\array_key_exists('TotalCompletions', $data) && null === $data['TotalCompletions']) {
            $object->setTotalCompletions(null);
            unset($data['TotalCompletions']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('maxConcurrent') && null !== $data->getMaxConcurrent()) {
            $dataArray['MaxConcurrent'] = $data->getMaxConcurrent();
        }
        if ($data->isInitialized('totalCompletions') && null !== $data->getTotalCompletions()) {
            $dataArray['TotalCompletions'] = $data->getTotalCompletions();
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\API\Model\ServiceSpecModeReplicatedJob::class => false];
    }
}
