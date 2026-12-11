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

class ServiceSpecModeNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \Docker\API\Model\ServiceSpecMode::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \Docker\API\Model\ServiceSpecMode::class === $data::class;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\API\Model\ServiceSpecMode();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('Replicated', $data) && null !== $data['Replicated']) {
            $object->setReplicated($this->denormalizer->denormalize($data['Replicated'], \Docker\API\Model\ServiceSpecModeReplicated::class, 'json', $context));
            unset($data['Replicated']);
        } elseif (\array_key_exists('Replicated', $data) && null === $data['Replicated']) {
            $object->setReplicated(null);
            unset($data['Replicated']);
        }
        if (\array_key_exists('Global', $data) && null !== $data['Global']) {
            $values = new \Docker\API\Runtime\JsonObject();
            foreach ($data['Global'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->setGlobal($values);
            unset($data['Global']);
        } elseif (\array_key_exists('Global', $data) && null === $data['Global']) {
            $object->setGlobal(null);
            unset($data['Global']);
        }
        if (\array_key_exists('ReplicatedJob', $data) && null !== $data['ReplicatedJob']) {
            $object->setReplicatedJob($this->denormalizer->denormalize($data['ReplicatedJob'], \Docker\API\Model\ServiceSpecModeReplicatedJob::class, 'json', $context));
            unset($data['ReplicatedJob']);
        } elseif (\array_key_exists('ReplicatedJob', $data) && null === $data['ReplicatedJob']) {
            $object->setReplicatedJob(null);
            unset($data['ReplicatedJob']);
        }
        if (\array_key_exists('GlobalJob', $data) && null !== $data['GlobalJob']) {
            $values_1 = new \Docker\API\Runtime\JsonObject();
            foreach ($data['GlobalJob'] as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $object->setGlobalJob($values_1);
            unset($data['GlobalJob']);
        } elseif (\array_key_exists('GlobalJob', $data) && null === $data['GlobalJob']) {
            $object->setGlobalJob(null);
            unset($data['GlobalJob']);
        }
        foreach ($data as $key_2 => $value_2) {
            if (preg_match('/.*/', (string) $key_2)) {
                $object[$key_2] = $value_2;
            }
        }

        return $object;
    }

    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if ($data->isInitialized('replicated') && null !== $data->getReplicated()) {
            $dataArray['Replicated'] = null === $data->getReplicated() ? null : new \Docker\API\Runtime\JsonObject($this->normalizer->normalize($data->getReplicated(), 'json', $context));
        }
        if ($data->isInitialized('global') && null !== $data->getGlobal()) {
            $values = new \Docker\API\Runtime\JsonObject();
            foreach ($data->getGlobal() as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['Global'] = $values;
        }
        if ($data->isInitialized('replicatedJob') && null !== $data->getReplicatedJob()) {
            $dataArray['ReplicatedJob'] = null === $data->getReplicatedJob() ? null : new \Docker\API\Runtime\JsonObject($this->normalizer->normalize($data->getReplicatedJob(), 'json', $context));
        }
        if ($data->isInitialized('globalJob') && null !== $data->getGlobalJob()) {
            $values_1 = new \Docker\API\Runtime\JsonObject();
            foreach ($data->getGlobalJob() as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $dataArray['GlobalJob'] = $values_1;
        }
        foreach ($data->additionalPropertyEntries() as $key_2 => $value_2) {
            if (preg_match('/.*/', (string) $key_2)) {
                $dataArray[$key_2] = $value_2;
            }
        }

        return $dataArray;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\API\Model\ServiceSpecMode::class => false];
    }
}
