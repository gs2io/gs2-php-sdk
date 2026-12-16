<?php
/*
 * Copyright 2016-2018 Game Server Services, Inc. or its affiliates. All Rights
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

namespace Gs2\Core\Exception;

use Gs2\Core\Model\RequestError;

/**
 * Exception for 426 Upgrade Required errors: the client version is too old, when the project enforces
 * GS2-Version's version check on all APIs. The reason in the error details: "required" means the version check
 * must be run again; "outdated" means the app must be updated.
 * 
 * @author Game Server Services, inc. <contact@gs2.io>
 * @copyright Game Server Services, Inc.
 *
 */
class UpgradeRequiredException extends Gs2Exception {

    /**
     * Constructor
     *
     * @param array $errors List of errors
     */
    function __construct($errors) {
        if(is_null($errors)) {
            $errors = [];
        }
        parent::__construct(json_encode($errors));
    }

    /**
     * Get the list of errors
     *
     * @return RequestError[] List of errors
     */
    function getErrors(): array {
        return $this->errors;
    }
}