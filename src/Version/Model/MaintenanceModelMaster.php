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

namespace Gs2\Version\Model;

use Gs2\Core\Model\IModel;


/**
 * Maintenance Model Master
 *
 * @see https://docs.gs2.io/api_reference/version/sdk/#maintenancemodelmaster
 */
class MaintenanceModelMaster implements IModel {
	/**
     * @var string Maintenance Model Master GRN
	 */
	private $maintenanceModelId;
	/**
     * @var string Maintenance Model name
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
     * @var string GS2-Schedule event GRN of the maintenance period
	 */
	private $scheduleEventId;
	/**
     * @var string Security policy of the APIs to stop
	 */
	private $denySecurityPolicyId;
	/**
     * @var array User IDs not stopped by the maintenance
	 */
	private $allowUserIds;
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
    /** @return string|null Maintenance Model Master GRN */
	public function getMaintenanceModelId(): ?string {
		return $this->maintenanceModelId;
	}
    /** @param string|null $maintenanceModelId Maintenance Model Master GRN */
	public function setMaintenanceModelId(?string $maintenanceModelId) {
		$this->maintenanceModelId = $maintenanceModelId;
	}
    /**
     * @param string|null $maintenanceModelId Maintenance Model Master GRN
     * @return MaintenanceModelMaster
     */
	public function withMaintenanceModelId(?string $maintenanceModelId): MaintenanceModelMaster {
		$this->maintenanceModelId = $maintenanceModelId;
		return $this;
	}
    /** @return string|null Maintenance Model name */
	public function getName(): ?string {
		return $this->name;
	}
    /** @param string|null $name Maintenance Model name */
	public function setName(?string $name) {
		$this->name = $name;
	}
    /**
     * @param string|null $name Maintenance Model name
     * @return MaintenanceModelMaster
     */
	public function withName(?string $name): MaintenanceModelMaster {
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
     * @return MaintenanceModelMaster
     */
	public function withDescription(?string $description): MaintenanceModelMaster {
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
     * @return MaintenanceModelMaster
     */
	public function withMetadata(?string $metadata): MaintenanceModelMaster {
		$this->metadata = $metadata;
		return $this;
	}
    /** @return string|null GS2-Schedule event GRN of the maintenance period */
	public function getScheduleEventId(): ?string {
		return $this->scheduleEventId;
	}
    /** @param string|null $scheduleEventId GS2-Schedule event GRN of the maintenance period */
	public function setScheduleEventId(?string $scheduleEventId) {
		$this->scheduleEventId = $scheduleEventId;
	}
    /**
     * @param string|null $scheduleEventId GS2-Schedule event GRN of the maintenance period
     * @return MaintenanceModelMaster
     */
	public function withScheduleEventId(?string $scheduleEventId): MaintenanceModelMaster {
		$this->scheduleEventId = $scheduleEventId;
		return $this;
	}
    /** @return string|null Security policy of the APIs to stop */
	public function getDenySecurityPolicyId(): ?string {
		return $this->denySecurityPolicyId;
	}
    /** @param string|null $denySecurityPolicyId Security policy of the APIs to stop */
	public function setDenySecurityPolicyId(?string $denySecurityPolicyId) {
		$this->denySecurityPolicyId = $denySecurityPolicyId;
	}
    /**
     * @param string|null $denySecurityPolicyId Security policy of the APIs to stop
     * @return MaintenanceModelMaster
     */
	public function withDenySecurityPolicyId(?string $denySecurityPolicyId): MaintenanceModelMaster {
		$this->denySecurityPolicyId = $denySecurityPolicyId;
		return $this;
	}
    /** @return array|null User IDs not stopped by the maintenance */
	public function getAllowUserIds(): ?array {
		return $this->allowUserIds;
	}
    /** @param array|null $allowUserIds User IDs not stopped by the maintenance */
	public function setAllowUserIds(?array $allowUserIds) {
		$this->allowUserIds = $allowUserIds;
	}
    /**
     * @param array|null $allowUserIds User IDs not stopped by the maintenance
     * @return MaintenanceModelMaster
     */
	public function withAllowUserIds(?array $allowUserIds): MaintenanceModelMaster {
		$this->allowUserIds = $allowUserIds;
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
     * @return MaintenanceModelMaster
     */
	public function withCreatedAt(?int $createdAt): MaintenanceModelMaster {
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
     * @return MaintenanceModelMaster
     */
	public function withUpdatedAt(?int $updatedAt): MaintenanceModelMaster {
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
     * @return MaintenanceModelMaster
     */
	public function withRevision(?int $revision): MaintenanceModelMaster {
		$this->revision = $revision;
		return $this;
	}

    public static function fromJson(?array $data): ?MaintenanceModelMaster {
        if ($data === null) {
            return null;
        }
        return (new MaintenanceModelMaster())
            ->withMaintenanceModelId(array_key_exists('maintenanceModelId', $data) && $data['maintenanceModelId'] !== null ? $data['maintenanceModelId'] : null)
            ->withName(array_key_exists('name', $data) && $data['name'] !== null ? $data['name'] : null)
            ->withDescription(array_key_exists('description', $data) && $data['description'] !== null ? $data['description'] : null)
            ->withMetadata(array_key_exists('metadata', $data) && $data['metadata'] !== null ? $data['metadata'] : null)
            ->withScheduleEventId(array_key_exists('scheduleEventId', $data) && $data['scheduleEventId'] !== null ? $data['scheduleEventId'] : null)
            ->withDenySecurityPolicyId(array_key_exists('denySecurityPolicyId', $data) && $data['denySecurityPolicyId'] !== null ? $data['denySecurityPolicyId'] : null)
            ->withAllowUserIds(!array_key_exists('allowUserIds', $data) || $data['allowUserIds'] === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $data['allowUserIds']
            ))
            ->withCreatedAt(array_key_exists('createdAt', $data) && $data['createdAt'] !== null ? $data['createdAt'] : null)
            ->withUpdatedAt(array_key_exists('updatedAt', $data) && $data['updatedAt'] !== null ? $data['updatedAt'] : null)
            ->withRevision(array_key_exists('revision', $data) && $data['revision'] !== null ? $data['revision'] : null);
    }

    public function toJson(): array {
        return array(
            "maintenanceModelId" => $this->getMaintenanceModelId(),
            "name" => $this->getName(),
            "description" => $this->getDescription(),
            "metadata" => $this->getMetadata(),
            "scheduleEventId" => $this->getScheduleEventId(),
            "denySecurityPolicyId" => $this->getDenySecurityPolicyId(),
            "allowUserIds" => $this->getAllowUserIds() === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $this->getAllowUserIds()
            ),
            "createdAt" => $this->getCreatedAt(),
            "updatedAt" => $this->getUpdatedAt(),
            "revision" => $this->getRevision(),
        );
    }
}