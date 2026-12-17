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

namespace Gs2\Version\Result;

use Gs2\Core\Model\IResult;
use Gs2\Version\Model\Version;
use Gs2\Version\Model\ScheduleVersion;
use Gs2\Version\Model\VersionModel;
use Gs2\Version\Model\Status;
use Gs2\Version\Model\Maintenance;

/**
 * Result of checkVersionByUserId: Check Version by User ID
 *
 * @see https://docs.gs2.io/api_reference/version/sdk/#checkversionbyuserid
 */
class CheckVersionByUserIdResult implements IResult {
    /** @var string Signed in to the project token. */
    private $projectToken;
    /** @var array Version Verification Results List of Warnings */
    private $warnings;
    /** @var array Version Verification Results List of errors */
    private $errors;
    /** @var array Maintenances running at the time of the check that stop this player. While one of them stops all APIs (stopsAllApis), no project token is issued. Players let through by a Maintenance Model (allowUserIds) or by the check script do not get them. */
    private $maintenances;
    /** @var string Context stack that carries the proof of the versions that passed the check (only when the namespace enforces the version check on all APIs or has Maintenance Models). The game engine SDKs use it as the default context stack, so later requests carry the proof. Valid for 7 days. */
    private $newContextStack;

    /** @return string|null Signed in to the project token. */
	public function getProjectToken(): ?string {
		return $this->projectToken;
	}

    /** @param string|null $projectToken Signed in to the project token. */
	public function setProjectToken(?string $projectToken) {
		$this->projectToken = $projectToken;
	}

    /**
     * @param string|null $projectToken Signed in to the project token.
     * @return CheckVersionByUserIdResult
     */
	public function withProjectToken(?string $projectToken): CheckVersionByUserIdResult {
		$this->projectToken = $projectToken;
		return $this;
	}

    /** @return array|null Version Verification Results List of Warnings */
	public function getWarnings(): ?array {
		return $this->warnings;
	}

    /** @param array|null $warnings Version Verification Results List of Warnings */
	public function setWarnings(?array $warnings) {
		$this->warnings = $warnings;
	}

    /**
     * @param array|null $warnings Version Verification Results List of Warnings
     * @return CheckVersionByUserIdResult
     */
	public function withWarnings(?array $warnings): CheckVersionByUserIdResult {
		$this->warnings = $warnings;
		return $this;
	}

    /** @return array|null Version Verification Results List of errors */
	public function getErrors(): ?array {
		return $this->errors;
	}

    /** @param array|null $errors Version Verification Results List of errors */
	public function setErrors(?array $errors) {
		$this->errors = $errors;
	}

    /**
     * @param array|null $errors Version Verification Results List of errors
     * @return CheckVersionByUserIdResult
     */
	public function withErrors(?array $errors): CheckVersionByUserIdResult {
		$this->errors = $errors;
		return $this;
	}

    /** @return array|null Maintenances running at the time of the check that stop this player. While one of them stops all APIs (stopsAllApis), no project token is issued. Players let through by a Maintenance Model (allowUserIds) or by the check script do not get them. */
	public function getMaintenances(): ?array {
		return $this->maintenances;
	}

    /** @param array|null $maintenances Maintenances running at the time of the check that stop this player. While one of them stops all APIs (stopsAllApis), no project token is issued. Players let through by a Maintenance Model (allowUserIds) or by the check script do not get them. */
	public function setMaintenances(?array $maintenances) {
		$this->maintenances = $maintenances;
	}

    /**
     * @param array|null $maintenances Maintenances running at the time of the check that stop this player. While one of them stops all APIs (stopsAllApis), no project token is issued. Players let through by a Maintenance Model (allowUserIds) or by the check script do not get them.
     * @return CheckVersionByUserIdResult
     */
	public function withMaintenances(?array $maintenances): CheckVersionByUserIdResult {
		$this->maintenances = $maintenances;
		return $this;
	}

    /** @return string|null Context stack that carries the proof of the versions that passed the check (only when the namespace enforces the version check on all APIs or has Maintenance Models). The game engine SDKs use it as the default context stack, so later requests carry the proof. Valid for 7 days. */
	public function getNewContextStack(): ?string {
		return $this->newContextStack;
	}

    /** @param string|null $newContextStack Context stack that carries the proof of the versions that passed the check (only when the namespace enforces the version check on all APIs or has Maintenance Models). The game engine SDKs use it as the default context stack, so later requests carry the proof. Valid for 7 days. */
	public function setNewContextStack(?string $newContextStack) {
		$this->newContextStack = $newContextStack;
	}

    /**
     * @param string|null $newContextStack Context stack that carries the proof of the versions that passed the check (only when the namespace enforces the version check on all APIs or has Maintenance Models). The game engine SDKs use it as the default context stack, so later requests carry the proof. Valid for 7 days.
     * @return CheckVersionByUserIdResult
     */
	public function withNewContextStack(?string $newContextStack): CheckVersionByUserIdResult {
		$this->newContextStack = $newContextStack;
		return $this;
	}

    public static function fromJson(?array $data): ?CheckVersionByUserIdResult {
        if ($data === null) {
            return null;
        }
        return (new CheckVersionByUserIdResult())
            ->withProjectToken(array_key_exists('projectToken', $data) && $data['projectToken'] !== null ? $data['projectToken'] : null)
            ->withWarnings(!array_key_exists('warnings', $data) || $data['warnings'] === null ? null : array_map(
                function ($item) {
                    return Status::fromJson($item);
                },
                $data['warnings']
            ))
            ->withErrors(!array_key_exists('errors', $data) || $data['errors'] === null ? null : array_map(
                function ($item) {
                    return Status::fromJson($item);
                },
                $data['errors']
            ))
            ->withMaintenances(!array_key_exists('maintenances', $data) || $data['maintenances'] === null ? null : array_map(
                function ($item) {
                    return Maintenance::fromJson($item);
                },
                $data['maintenances']
            ))
            ->withNewContextStack(array_key_exists('newContextStack', $data) && $data['newContextStack'] !== null ? $data['newContextStack'] : null);
    }

    public function toJson(): array {
        return array(
            "projectToken" => $this->getProjectToken(),
            "warnings" => $this->getWarnings() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getWarnings()
            ),
            "errors" => $this->getErrors() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getErrors()
            ),
            "maintenances" => $this->getMaintenances() === null ? null : array_map(
                function ($item) {
                    return $item->toJson();
                },
                $this->getMaintenances()
            ),
            "newContextStack" => $this->getNewContextStack(),
        );
    }
}