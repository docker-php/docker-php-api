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

class TaskSpecContainerSpecSecretsItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use CheckArray;
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return \Docker\API\Model\TaskSpecContainerSpecSecretsItem::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return \is_object($data) && \Docker\API\Model\TaskSpecContainerSpecSecretsItem::class === $data::class;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\API\Model\TaskSpecContainerSpecSecretsItem();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('File', $data) && null !== $data['File']) {
            $object->setFile($this->denormalizer->denormalize($data['File'], \Docker\API\Model\TaskSpecContainerSpecSecretsItemFile::class, 'json', $context));
            unset($data['File']);
        } elseif (\array_key_exists('File', $data) && null === $data['File']) {
            $object->setFile(null);
            unset($data['File']);
        }
        if (\array_key_exists('SecretID', $data) && null !== $data['SecretID']) {
            $object->setSecretID($data['SecretID']);
            unset($data['SecretID']);
        } elseif (\array_key_exists('SecretID', $data) && null === $data['SecretID']) {
            $object->setSecretID(null);
            unset($data['SecretID']);
        }
        if (\array_key_exists('SecretName', $data) && null !== $data['SecretName']) {
            $object->setSecretName($data['SecretName']);
            unset($data['SecretName']);
        } elseif (\array_key_exists('SecretName', $data) && null === $data['SecretName']) {
            $object->setSecretName(null);
            unset($data['SecretName']);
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
        if ($data->isInitialized('file') && null !== $data->getFile()) {
            $dataArray['File'] = null === $data->getFile() ? null : new \Docker\API\Runtime\JsonObject($this->normalizer->normalize($data->getFile(), 'json', $context));
        }
        if ($data->isInitialized('secretID') && null !== $data->getSecretID()) {
            $dataArray['SecretID'] = $data->getSecretID();
        }
        if ($data->isInitialized('secretName') && null !== $data->getSecretName()) {
            $dataArray['SecretName'] = $data->getSecretName();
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
        return [\Docker\API\Model\TaskSpecContainerSpecSecretsItem::class => false];
    }
}
