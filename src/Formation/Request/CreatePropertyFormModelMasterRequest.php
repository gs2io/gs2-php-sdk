<?php
/*
 * Copyright 2016 Game Server Services, Inc. or its affiliates. All Rights
 * Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */

namespace Gs2\Formation\Request;

use Gs2\Core\Control\Gs2BasicRequest;
use Gs2\Formation\Model\SlotModel;

/**
 * Request for createPropertyFormModelMaster: Create Property Form Model Master
 *
 * @see https://docs.gs2.io/api_reference/formation/sdk/#createpropertyformmodelmaster
 */
class CreatePropertyFormModelMasterRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Property Form Model name */
    private $name;
    /** @var string Description */
    private $description;
    /** @var string Metadata */
    private $metadata;
    /** @var array List of Slot Model */
    private $slots;
    /** @var string Prohibit Duplicate Property IDs Between Slots */
    private $enableUniquePropertyId;
    /** @var string Regular Expression to Extract the Part Used for the Duplicate Check */
    private $uniquePropertyIdRegex;
    /** @return string|null Namespace name */
	public function getNamespaceName(): ?string {
		return $this->namespaceName;
	}
    /** @param string|null $namespaceName Namespace name */
	public function setNamespaceName(?string $namespaceName) {
		$this->namespaceName = $namespaceName;
	}
    /**
     * @param string|null $namespaceName Namespace name
     * @return CreatePropertyFormModelMasterRequest
     */
	public function withNamespaceName(?string $namespaceName): CreatePropertyFormModelMasterRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null Property Form Model name */
	public function getName(): ?string {
		return $this->name;
	}
    /** @param string|null $name Property Form Model name */
	public function setName(?string $name) {
		$this->name = $name;
	}
    /**
     * @param string|null $name Property Form Model name
     * @return CreatePropertyFormModelMasterRequest
     */
	public function withName(?string $name): CreatePropertyFormModelMasterRequest {
		$this->name = $name;
		return $this;
	}
    /** @return string|null Description */
	public function getDescription(): ?string {
		return $this->description;
	}
    /** @param string|null $description Description */
	public function setDescription(?string $description) {
		$this->description = $description;
	}
    /**
     * @param string|null $description Description
     * @return CreatePropertyFormModelMasterRequest
     */
	public function withDescription(?string $description): CreatePropertyFormModelMasterRequest {
		$this->description = $description;
		return $this;
	}
    /** @return string|null Metadata */
	public function getMetadata(): ?string {
		return $this->metadata;
	}
    /** @param string|null $metadata Metadata */
	public function setMetadata(?string $metadata) {
		$this->metadata = $metadata;
	}
    /**
     * @param string|null $metadata Metadata
     * @return CreatePropertyFormModelMasterRequest
     */
	public function withMetadata(?string $metadata): CreatePropertyFormModelMasterRequest {
		$this->metadata = $metadata;
		return $this;
	}
    /** @return array|null List of Slot Model */
	public function getSlots(): ?array {
		return $this->slots;
	}
    /** @param array|null $slots List of Slot Model */
	public function setSlots(?array $slots) {
		$this->slots = $slots;
	}
    /**
     * @param array|null $slots List of Slot Model
     * @return CreatePropertyFormModelMasterRequest
     */
	public function withSlots(?array $slots): CreatePropertyFormModelMasterRequest {
		$this->slots = $slots;
		return $this;
	}
    /** @return string|null Prohibit Duplicate Property IDs Between Slots */
	public function getEnableUniquePropertyId(): ?string {
		return $this->enableUniquePropertyId;
	}
    /** @param string|null $enableUniquePropertyId Prohibit Duplicate Property IDs Between Slots */
	public function setEnableUniquePropertyId(?string $enableUniquePropertyId) {
		$this->enableUniquePropertyId = $enableUniquePropertyId;
	}
    /**
     * @param string|null $enableUniquePropertyId Prohibit Duplicate Property IDs Between Slots
     * @return CreatePropertyFormModelMasterRequest
     */
	public function withEnableUniquePropertyId(?string $enableUniquePropertyId): CreatePropertyFormModelMasterRequest {
		$this->enableUniquePropertyId = $enableUniquePropertyId;
		return $this;
	}
    /** @return string|null Regular Expression to Extract the Part Used for the Duplicate Check */
	public function getUniquePropertyIdRegex(): ?string {
		return $this->uniquePropertyIdRegex;
	}
    /** @param string|null $uniquePropertyIdRegex Regular Expression to Extract the Part Used for the Duplicate Check */
	public function setUniquePropertyIdRegex(?string $uniquePropertyIdRegex) {
		$this->uniquePropertyIdRegex = $uniquePropertyIdRegex;
	}
    /**
     * @param string|null $uniquePropertyIdRegex Regular Expression to Extract the Part Used for the Duplicate Check
     * @return CreatePropertyFormModelMasterRequest
     */
	public function withUniquePropertyIdRegex(?string $uniquePropertyIdRegex): CreatePropertyFormModelMasterRequest {
		$this->uniquePropertyIdRegex = $uniquePropertyIdRegex;
		return $this;
	}

    public static function fromJson(?array $data): ?CreatePropertyFormModelMasterRequest {
        if ($data === null) {
            return null;
        }
        return (new CreatePropertyFormModelMasterRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withName(array_key_exists('name', $data) && $data['name'] !== null ? $data['name'] : null)
            ->withDescription(array_key_exists('description', $data) && $data['description'] !== null ? $data['description'] : null)
            ->withMetadata(array_key_exists('metadata', $data) && $data['metadata'] !== null ? $data['metadata'] : null)
            ->withSlots(!array_key_exists('slots', $data) || $data['slots'] === null ? null : array_map(
                function ($item) {
                    return SlotModel::fromJson($item);
                },
                $data['slots']
            ))
            ->withEnableUniquePropertyId(array_key_exists('enableUniquePropertyId', $data) && $data['enableUniquePropertyId'] !== null ? $data['enableUniquePropertyId'] : null)
            ->withUniquePropertyIdRegex(array_key_exists('uniquePropertyIdRegex', $data) && $data['uniquePropertyIdRegex'] !== null ? $data['uniquePropertyIdRegex'] : null);
    }

    public function toJson(): array {
        return array(
            "namespaceName" => $this->getNamespaceName(),
            "name" => $this->getName(),
            "description" => $this->getDescription(),
            "metadata" => $this->getMetadata(),
            "slots" => $this->getSlots() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getSlots()
            ),
            "enableUniquePropertyId" => $this->getEnableUniquePropertyId(),
            "uniquePropertyIdRegex" => $this->getUniquePropertyIdRegex(),
        );
    }
}