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
 * Maintenance Model
 *
 * @see https://docs.gs2.io/api_reference/version/sdk/#maintenancemodel
 */
class MaintenanceModel implements IModel {
	/**
     * @var string Maintenance Model GRN
	 */
	private $maintenanceModelId;
	/**
     * @var string Maintenance Model name
	 */
	private $name;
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
    /** @return string|null Maintenance Model GRN */
	public function getMaintenanceModelId(): ?string {
		return $this->maintenanceModelId;
	}
    /** @param string|null $maintenanceModelId Maintenance Model GRN */
	public function setMaintenanceModelId(?string $maintenanceModelId) {
		$this->maintenanceModelId = $maintenanceModelId;
	}
    /**
     * @param string|null $maintenanceModelId Maintenance Model GRN
     * @return MaintenanceModel
     */
	public function withMaintenanceModelId(?string $maintenanceModelId): MaintenanceModel {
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
     * @return MaintenanceModel
     */
	public function withName(?string $name): MaintenanceModel {
		$this->name = $name;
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
     * @return MaintenanceModel
     */
	public function withMetadata(?string $metadata): MaintenanceModel {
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
     * @return MaintenanceModel
     */
	public function withScheduleEventId(?string $scheduleEventId): MaintenanceModel {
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
     * @return MaintenanceModel
     */
	public function withDenySecurityPolicyId(?string $denySecurityPolicyId): MaintenanceModel {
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
     * @return MaintenanceModel
     */
	public function withAllowUserIds(?array $allowUserIds): MaintenanceModel {
		$this->allowUserIds = $allowUserIds;
		return $this;
	}

    public static function fromJson(?array $data): ?MaintenanceModel {
        if ($data === null) {
            return null;
        }
        return (new MaintenanceModel())
            ->withMaintenanceModelId(array_key_exists('maintenanceModelId', $data) && $data['maintenanceModelId'] !== null ? $data['maintenanceModelId'] : null)
            ->withName(array_key_exists('name', $data) && $data['name'] !== null ? $data['name'] : null)
            ->withMetadata(array_key_exists('metadata', $data) && $data['metadata'] !== null ? $data['metadata'] : null)
            ->withScheduleEventId(array_key_exists('scheduleEventId', $data) && $data['scheduleEventId'] !== null ? $data['scheduleEventId'] : null)
            ->withDenySecurityPolicyId(array_key_exists('denySecurityPolicyId', $data) && $data['denySecurityPolicyId'] !== null ? $data['denySecurityPolicyId'] : null)
            ->withAllowUserIds(!array_key_exists('allowUserIds', $data) || $data['allowUserIds'] === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $data['allowUserIds']
            ));
    }

    public function toJson(): array {
        return array(
            "maintenanceModelId" => $this->getMaintenanceModelId(),
            "name" => $this->getName(),
            "metadata" => $this->getMetadata(),
            "scheduleEventId" => $this->getScheduleEventId(),
            "denySecurityPolicyId" => $this->getDenySecurityPolicyId(),
            "allowUserIds" => $this->getAllowUserIds() === null ? null : array_map(
                function ($item) {
                    return $item;
                },
                $this->getAllowUserIds()
            ),
        );
    }
}