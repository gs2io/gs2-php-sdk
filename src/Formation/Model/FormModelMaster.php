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

namespace Gs2\Formation\Model;

use Gs2\Core\Model\IModel;


/**
 * Form Model Master
 *
 * @see https://docs.gs2.io/api_reference/formation/sdk/#formmodelmaster
 */
class FormModelMaster implements IModel {
	/**
     * @var string Form Model Master GRN
	 */
	private $formModelId;
	/**
     * @var string Form Model name
	 */
	private $name;
	/**
     * @var string Description
	 */
	private $description;
	/**
     * @var string Metadata
	 */
	private $metadata;
	/**
     * @var array List of Slot Model
	 */
	private $slots;
	/**
     * @var string Prohibit Duplicate Property IDs Between Slots
	 */
	private $enableUniquePropertyId;
	/**
     * @var string Regular Expression to Extract the Part Used for the Duplicate Check
	 */
	private $uniquePropertyIdRegex;
	/**
     * @var int Creation Timestamp
	 */
	private $createdAt;
	/**
     * @var int Last Updated Timestamp
	 */
	private $updatedAt;
	/**
     * @var int Revision
	 */
	private $revision;
    /** @return string|null Form Model Master GRN */
	public function getFormModelId(): ?string {
		return $this->formModelId;
	}
    /** @param string|null $formModelId Form Model Master GRN */
	public function setFormModelId(?string $formModelId) {
		$this->formModelId = $formModelId;
	}
    /**
     * @param string|null $formModelId Form Model Master GRN
     * @return FormModelMaster
     */
	public function withFormModelId(?string $formModelId): FormModelMaster {
		$this->formModelId = $formModelId;
		return $this;
	}
    /** @return string|null Form Model name */
	public function getName(): ?string {
		return $this->name;
	}
    /** @param string|null $name Form Model name */
	public function setName(?string $name) {
		$this->name = $name;
	}
    /**
     * @param string|null $name Form Model name
     * @return FormModelMaster
     */
	public function withName(?string $name): FormModelMaster {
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
     * @return FormModelMaster
     */
	public function withDescription(?string $description): FormModelMaster {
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
     * @return FormModelMaster
     */
	public function withMetadata(?string $metadata): FormModelMaster {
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
     * @return FormModelMaster
     */
	public function withSlots(?array $slots): FormModelMaster {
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
     * @return FormModelMaster
     */
	public function withEnableUniquePropertyId(?string $enableUniquePropertyId): FormModelMaster {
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
     * @return FormModelMaster
     */
	public function withUniquePropertyIdRegex(?string $uniquePropertyIdRegex): FormModelMaster {
		$this->uniquePropertyIdRegex = $uniquePropertyIdRegex;
		return $this;
	}
    /** @return int|null Creation Timestamp */
	public function getCreatedAt(): ?int {
		return $this->createdAt;
	}
    /** @param int|null $createdAt Creation Timestamp */
	public function setCreatedAt(?int $createdAt) {
		$this->createdAt = $createdAt;
	}
    /**
     * @param int|null $createdAt Creation Timestamp
     * @return FormModelMaster
     */
	public function withCreatedAt(?int $createdAt): FormModelMaster {
		$this->createdAt = $createdAt;
		return $this;
	}
    /** @return int|null Last Updated Timestamp */
	public function getUpdatedAt(): ?int {
		return $this->updatedAt;
	}
    /** @param int|null $updatedAt Last Updated Timestamp */
	public function setUpdatedAt(?int $updatedAt) {
		$this->updatedAt = $updatedAt;
	}
    /**
     * @param int|null $updatedAt Last Updated Timestamp
     * @return FormModelMaster
     */
	public function withUpdatedAt(?int $updatedAt): FormModelMaster {
		$this->updatedAt = $updatedAt;
		return $this;
	}
    /** @return int|null Revision */
	public function getRevision(): ?int {
		return $this->revision;
	}
    /** @param int|null $revision Revision */
	public function setRevision(?int $revision) {
		$this->revision = $revision;
	}
    /**
     * @param int|null $revision Revision
     * @return FormModelMaster
     */
	public function withRevision(?int $revision): FormModelMaster {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?FormModelMaster {
        if ($data === null) {
            return null;
        }
        return (new FormModelMaster())
            ->withFormModelId(array_key_exists('formModelId', $data) && $data['formModelId'] !== null ? $data['formModelId'] : null)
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
            ->withUniquePropertyIdRegex(array_key_exists('uniquePropertyIdRegex', $data) && $data['uniquePropertyIdRegex'] !== null ? $data['uniquePropertyIdRegex'] : null)
            ->withCreatedAt(array_key_exists('createdAt', $data) && $data['createdAt'] !== null ? $data['createdAt'] : null)
            ->withUpdatedAt(array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null ? $data['updatedAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "formModelId" => $this->getFormModelId(),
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
            "createdAt" => $this->getCreatedAt(),
            "updatedAt" => $this->getUpdatedAt(),
            "revision" => $this->getRevision(),
        );
    }
}