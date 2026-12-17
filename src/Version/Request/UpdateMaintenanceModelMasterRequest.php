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

namespace Gs2\Version\Request;

use Gs2\Core\Control\Gs2BasicRequest;

/**
 * Request for updateMaintenanceModelMaster: Update Maintenance Model Master
 *
 * @see https://docs.gs2.io/api_reference/version/sdk/#updatemaintenancemodelmaster
 */
class UpdateMaintenanceModelMasterRequest extends Gs2BasicRequest {
    /** @var string Namespace name */
    private $namespaceName;
    /** @var string Maintenance Model name */
    private $maintenanceName;
    /** @var string Description */
    private $description;
    /** @var string Metadata */
    private $metadata;
    /** @var string GS2-Schedule event GRN of the maintenance period */
    private $scheduleEventId;
    /** @var string Security policy of the APIs to stop */
    private $denySecurityPolicyId;
    /** @var array User IDs not stopped by the maintenance */
    private $allowUserIds;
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
     * @return UpdateMaintenanceModelMasterRequest
     */
	public function withNamespaceName(?string $namespaceName): UpdateMaintenanceModelMasterRequest {
		$this->namespaceName = $namespaceName;
		return $this;
	}
    /** @return string|null Maintenance Model name */
	public function getMaintenanceName(): ?string {
		return $this->maintenanceName;
	}
    /** @param string|null $maintenanceName Maintenance Model name */
	public function setMaintenanceName(?string $maintenanceName) {
		$this->maintenanceName = $maintenanceName;
	}
    /**
     * @param string|null $maintenanceName Maintenance Model name
     * @return UpdateMaintenanceModelMasterRequest
     */
	public function withMaintenanceName(?string $maintenanceName): UpdateMaintenanceModelMasterRequest {
		$this->maintenanceName = $maintenanceName;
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
     * @return UpdateMaintenanceModelMasterRequest
     */
	public function withDescription(?string $description): UpdateMaintenanceModelMasterRequest {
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
     * @return UpdateMaintenanceModelMasterRequest
     */
	public function withMetadata(?string $metadata): UpdateMaintenanceModelMasterRequest {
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
     * @return UpdateMaintenanceModelMasterRequest
     */
	public function withScheduleEventId(?string $scheduleEventId): UpdateMaintenanceModelMasterRequest {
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
     * @return UpdateMaintenanceModelMasterRequest
     */
	public function withDenySecurityPolicyId(?string $denySecurityPolicyId): UpdateMaintenanceModelMasterRequest {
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
     * @return UpdateMaintenanceModelMasterRequest
     */
	public function withAllowUserIds(?array $allowUserIds): UpdateMaintenanceModelMasterRequest {
		$this->allowUserIds = $allowUserIds;
		return $this;
	}

    public static function fromJson(?array $data): ?UpdateMaintenanceModelMasterRequest {
        if ($data === null) {
            return null;
        }
        return (new UpdateMaintenanceModelMasterRequest())
            ->withNamespaceName(array_key_exists('namespaceName', $data) && $data['namespaceName'] !== null ? $data['namespaceName'] : null)
            ->withMaintenanceName(array_key_exists('maintenanceName', $data) && $data['maintenanceName'] !== null ? $data['maintenanceName'] : null)
            ->withDescription(array_key_exists('description', $data) && $data['description'] !== null ? $data['description'] : null)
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
            "namespaceName" => $this->getNamespaceName(),
            "maintenanceName" => $this->getMaintenanceName(),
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
        );
    }
}